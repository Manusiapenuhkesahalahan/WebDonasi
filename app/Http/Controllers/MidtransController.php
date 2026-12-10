<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransController extends Controller
{
    private function konfigurasi(): void
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        if (filled(config('midtrans.notification_url'))) {
            Config::$overrideNotifUrl = config('midtrans.notification_url');
        }
    }

    /**
     * Dipanggil dari halaman donasi (AJAX).
     * Membuat transaksi di Midtrans, mencatat donasi berstatus "menunggu",
     * lalu mengembalikan token untuk membuka jendela pembayaran (Snap).
     */
    public function buat(Request $request)
    {
        if (blank(config('midtrans.server_key'))) {
            return response()->json(['message' => 'Pembayaran otomatis belum diaktifkan.'], 503);
        }

        $v = $request->validate([
            'kampanye_id' => 'required|exists:kampanye,id',
            'nominal'     => 'required|numeric|min:10000',
        ], [
            'nominal.min' => 'Nominal donasi minimal Rp 10.000.',
        ]);

        $kampanye = Kampanye::findOrFail($v['kampanye_id']);
        if ($kampanye->status !== 'aktif') {
            return response()->json(['message' => 'Kampanye ini sudah tidak aktif.'], 422);
        }

        $user    = $request->user();
        $nominal = (int) $v['nominal'];
        // order_id harus unik, maksimal 50 karakter
        $orderId = 'DON-'.$kampanye->id.'-'.$user->id.'-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4));

        $this->konfigurasi();

        try {
            $token = Snap::getSnapToken([
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $nominal],
                'customer_details'    => array_filter([
                    'first_name' => Str::limit($user->nama, 100, ''),
                    'email'      => $user->email,
                    'phone'      => $user->no_telepon,
                ]),
                'item_details' => [[
                    'id'       => 'K'.$kampanye->id,
                    'price'    => $nominal,
                    'quantity' => 1,
                    'name'     => Str::limit($kampanye->judul, 50, ''),
                ]],
                'callbacks' => [
                    'finish'   => route('donatur.dashboard', ['bayar' => 1]),
                    'unfinish' => route('donatur.dashboard'),
                    'error'    => route('donatur.dashboard'),
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Gagal terhubung ke Midtrans. Periksa kunci API dan koneksi internet.',
            ], 502);
        }

        $donasi = Donasi::create([
            'pengguna_id'       => $user->id,
            'kampanye_id'       => $kampanye->id,
            'nominal'           => $nominal,
            'metode_pembayaran' => 'Midtrans',
            'bukti_pembayaran'  => null,
            'status_verifikasi' => 'menunggu',
            'order_id'          => $orderId,
            'snap_token'        => $token,
            'tanggal_donasi'    => now()->toDateString(),
        ]);

        LogAktivitas::catat('Mulai bayar otomatis', 'Donasi',
            "Donasi #{$donasi->id} Rp ".number_format($nominal, 0, ',', '.')." ({$orderId})");

        return response()->json([
            'token'     => $token,
            'order_id'  => $orderId,
            'dashboard' => route('donatur.dashboard', ['bayar' => 1]),
        ]);
    }

    /**
     * Webhook: Midtrans memanggil alamat ini setiap status pembayaran berubah.
     * Alamat: POST /api/midtrans/notifikasi  (didaftarkan di dashboard Midtrans)
     */
    public function notifikasi(Request $request)
    {
        $p = $request->all();

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'] as $kunci) {
            if (!isset($p[$kunci])) {
                return response()->json(['message' => 'Payload tidak valid'], 400);
            }
        }

        // 1) Pastikan notifikasi benar-benar dari Midtrans: SHA512(order_id + status_code + gross_amount + signature_secret_key)
        $kunciRahasia = config('midtrans.signature_key') ?: config('midtrans.server_key');
        $tandaTangan  = hash('sha512', $p['order_id'].$p['status_code'].$p['gross_amount'].$kunciRahasia);
        if (!hash_equals($tandaTangan, (string) $p['signature_key'])) {
            return response()->json(['message' => 'Tanda tangan tidak valid'], 403);
        }

        // 2) Cari donasi. Jika tidak ada, balas 200 agar Midtrans berhenti mengirim ulang.
        $donasi = Donasi::where('order_id', $p['order_id'])->first();
        if (!$donasi) {
            return response()->json(['message' => 'Pesanan tidak dikenal, diabaikan']);
        }

        // 3) Jangan proses ulang donasi yang sudah final (Midtrans dapat mengirim notifikasi berulang)
        if ($donasi->status_verifikasi === 'terverifikasi') {
            return response()->json(['message' => 'OK']);
        }

        // 4) Nominal harus sama dengan yang tercatat
        if ((int) round((float) $p['gross_amount']) !== (int) round((float) $donasi->nominal)) {
            report(new \RuntimeException("Nominal tidak cocok untuk {$p['order_id']}"));

            return response()->json(['message' => 'Nominal tidak cocok'], 400);
        }

        // 5) Terjemahkan status Midtrans ke status sistem
        $status = $p['transaction_status'];
        $fraud  = $p['fraud_status'] ?? null;

        $baru = match (true) {
            $status === 'settlement'                              => 'terverifikasi',
            $status === 'capture' && $fraud === 'accept'          => 'terverifikasi',
            in_array($status, ['deny', 'cancel', 'expire', 'failure']) => 'ditolak',
            default                                               => 'menunggu',   // pending / challenge
        };

        $data = [
            'status_verifikasi' => $baru,
            'jenis_pembayaran'  => $p['payment_type'] ?? null,
            'metode_pembayaran' => $this->labelMetode($p['payment_type'] ?? null),
        ];

        if ($baru === 'terverifikasi') {
            $data['tanggal_verifikasi'] = now()->toDateString();
            $data['catatan']            = 'Terverifikasi otomatis oleh Midtrans.';
        } elseif ($baru === 'ditolak') {
            $data['tanggal_verifikasi'] = now()->toDateString();
            $data['catatan']            = 'Pembayaran tidak berhasil ('.$status.'). Silakan coba berdonasi kembali.';
        }

        $donasi->update($data);

        return response()->json(['message' => 'OK']);
    }

    private function labelMetode(?string $tipe): string
    {
        $nama = [
            'bank_transfer' => 'Virtual Account',
            'echannel'      => 'Mandiri Bill',
            'qris'          => 'QRIS',
            'gopay'         => 'GoPay',
            'shopeepay'     => 'ShopeePay',
            'credit_card'   => 'Kartu Kredit',
            'cstore'        => 'Gerai Retail',
            'akulaku'       => 'Akulaku',
            'kredivo'       => 'Kredivo',
        ][$tipe] ?? $tipe;

        return $nama ? Str::limit('Midtrans - '.$nama, 50, '') : 'Midtrans';
    }
}
