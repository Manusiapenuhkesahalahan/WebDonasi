<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DonasiDonaturController extends Controller
{
    /** Batas waktu pembayaran dalam menit sebelum otomatis dihapus (1440 menit = 24 jam). */
    private const BATAS_MENIT_BAYAR = 1440;

    /** Form donasi: pilih kampanye & nominal, lalu bayar lewat jendela Midtrans. */
    public function create(Request $request)
    {
        return view('portal.donasi.create', [
            'kampanye' => Kampanye::where('status', 'aktif')->orderBy('judul')->get(),
            'dipilih'  => $request->integer('kampanye'),
            'otomatis' => filled(config('midtrans.client_key')) && filled(config('midtrans.server_key')),
        ]);
    }

    /** Halaman "Donasi Saya": ringkasan, riwayat (dengan filter status), dan kampanye. */
    public function dashboard(Request $request)
    {
        $id = auth()->id();

        // Bersihkan otomatis transaksi menunggu yang sudah melewati batas waktu
        $jumlahDihapus = $this->bersihkanKadaluarsa($id);

        $status = in_array($request->status, ['menunggu', 'terverifikasi', 'ditolak']) ? $request->status : null;

        $hitung = Donasi::where('pengguna_id', $id)
            ->selectRaw('status_verifikasi, COUNT(*) as jml')
            ->groupBy('status_verifikasi')
            ->pluck('jml', 'status_verifikasi');

        return view('portal.donatur.dashboard', [
            'data' => Donasi::with('kampanye')
                ->where('pengguna_id', $id)
                ->when($status, fn ($q, $s) => $q->where('status_verifikasi', $s))
                ->latest()
                ->paginate(5)
                ->withQueryString(),
            'status' => $status,
            'hitung' => [
                'semua'         => (int) $hitung->sum(),
                'menunggu'      => (int) ($hitung['menunggu'] ?? 0),
                'terverifikasi' => (int) ($hitung['terverifikasi'] ?? 0),
                'ditolak'       => (int) ($hitung['ditolak'] ?? 0),
            ],
            'total' => (float) Donasi::where('pengguna_id', $id)->where('status_verifikasi', 'terverifikasi')->sum('nominal'),
            'jumlahKampanye' => Donasi::where('pengguna_id', $id)->where('status_verifikasi', 'terverifikasi')->distinct()->count('kampanye_id'),
            'kampanye' => Kampanye::denganTotal()->where('status', 'aktif')->latest()->take(6)->get(),
            'otomatis' => filled(config('midtrans.client_key')) && filled(config('midtrans.server_key')),
            'adaOtomatisMenunggu' => Donasi::where('pengguna_id', $id)->whereNotNull('order_id')->where('status_verifikasi', 'menunggu')->exists(),
            'jumlahDihapus' => $jumlahDihapus,
            'batasMenitBayar' => self::BATAS_MENIT_BAYAR,
        ]);
    }

    /** Cek status transaksi Midtrans via AJAX di latar belakang tanpa menutup popup. */
    public function cekStatus($id)
    {
        $donasi = Donasi::where('pengguna_id', auth()->id())->findOrFail($id);

        if ($donasi->status_verifikasi === 'menunggu') {
            // 1. Jika melewati batas waktu lokal, langsung hapus otomatis
            if ($donasi->created_at && $donasi->created_at->lt(now()->subMinutes(self::BATAS_MENIT_BAYAR))) {
                $this->hapusDonasi($donasi);

                return response()->json(['status' => 'expired_deleted']);
            }

            // 2. Cek langsung ke API Midtrans
            if ($donasi->order_id && filled(config('midtrans.server_key'))) {
                try {
                    $baseUrl = config('midtrans.is_production', false)
                        ? 'https://api.midtrans.com/v2/'
                        : 'https://api.sandbox.midtrans.com/v2/';

                    $response = Http::withBasicAuth(config('midtrans.server_key'), '')
                        ->timeout(3)
                        ->acceptJson()
                        ->get($baseUrl . $donasi->order_id . '/status');

                    if ($response->successful()) {
                        $trxStatus   = $response->json('transaction_status');
                        $paymentType = $response->json('payment_type');

                        if (in_array($trxStatus, ['settlement', 'capture'])) {
                            $donasi->update([
                                'status_verifikasi' => 'terverifikasi',
                                'metode_pembayaran' => $paymentType
                                    ? 'Midtrans - ' . strtoupper(str_replace('_', ' ', $paymentType))
                                    : $donasi->metode_pembayaran,
                            ]);
                        } elseif ($trxStatus === 'expire') {
                            // Waktu bayar di Midtrans habis -> hapus otomatis
                            $this->hapusDonasi($donasi);

                            return response()->json(['status' => 'expired_deleted']);
                        } elseif (in_array($trxStatus, ['cancel', 'deny'])) {
                            $donasi->update([
                                'status_verifikasi' => 'ditolak',
                            ]);
                        }
                    }
                } catch (\Throwable $e) {
                    // Abaikan jika metode bayar belum dipilih di Snap
                }
            }
        }

        return response()->json([
            'status' => $donasi->status_verifikasi,
        ]);
    }

    /** Hapus riwayat pembayaran secara manual oleh donatur (khusus yang belum terverifikasi). */
    public function destroy($id)
    {
        $donasi = Donasi::where('pengguna_id', auth()->id())->findOrFail($id);

        if ($donasi->status_verifikasi === 'terverifikasi') {
            return back()->with('error', 'Donasi yang sudah berhasil diverifikasi tidak dapat dihapus.');
        }

        $this->hapusDonasi($donasi);

        return redirect()->route('donatur.dashboard')->with('sukses', 'Riwayat pembayaran berhasil dihapus.');
    }

    /** Mengecek & menghapus otomatis transaksi menunggu yang sudah kedaluwarsa. */
    private function bersihkanKadaluarsa(int $penggunaId): int
    {
        $terhapus = 0;
        $antreanMenunggu = Donasi::where('pengguna_id', $penggunaId)
            ->where('status_verifikasi', 'menunggu')
            ->get();

        foreach ($antreanMenunggu as $donasi) {
            // Cek batas waktu lokal terlebih dahulu
            if ($donasi->created_at && $donasi->created_at->lt(now()->subMinutes(self::BATAS_MENIT_BAYAR))) {
                $this->hapusDonasi($donasi);
                $terhapus++;
                continue;
            }

            // Cek ke Midtrans apakah statusnya sudah expire
            if ($donasi->order_id && filled(config('midtrans.server_key'))) {
                try {
                    $baseUrl = config('midtrans.is_production', false)
                        ? 'https://api.midtrans.com/v2/'
                        : 'https://api.sandbox.midtrans.com/v2/';

                    $response = Http::withBasicAuth(config('midtrans.server_key'), '')
                        ->timeout(3)
                        ->acceptJson()
                        ->get($baseUrl . $donasi->order_id . '/status');

                    if ($response->successful()) {
                        $trxStatus = $response->json('transaction_status');

                        if ($trxStatus === 'expire') {
                            $this->hapusDonasi($donasi);
                            $terhapus++;
                        } elseif (in_array($trxStatus, ['settlement', 'capture'])) {
                            $paymentType = $response->json('payment_type');
                            $donasi->update([
                                'status_verifikasi' => 'terverifikasi',
                                'metode_pembayaran' => $paymentType
                                    ? 'Midtrans - ' . strtoupper(str_replace('_', ' ', $paymentType))
                                    : $donasi->metode_pembayaran,
                            ]);
                        }
                    }
                } catch (\Throwable $e) {
                    // Lewati jika belum ada transaksi di Midtrans
                }
            }
        }

        return $terhapus;
    }

    /** Hapus record donasi beserta file bukti pembayaran jika ada. */
    private function hapusDonasi(Donasi $donasi): void
    {
        if ($donasi->bukti_pembayaran) {
            Storage::disk('public')->delete($donasi->bukti_pembayaran);
        }

        $donasi->delete();
    }
}
