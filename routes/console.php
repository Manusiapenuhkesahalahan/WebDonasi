<?php

use App\Models\Donasi;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Bersihkan otomatis tagihan menunggu yang sudah melewati batas waktu setiap jam
Schedule::call(function () {
    $batasMenit = 1440; // Samakan dengan BATAS_MENIT_BAYAR di DonasiDonaturController

    Donasi::where('status_verifikasi', 'menunggu')
        ->each(function (Donasi $donasi) use ($batasMenit) {
            $lewatBatasLokal = $donasi->created_at && $donasi->created_at->lt(now()->subMinutes($batasMenit));
            $expireDiMidtrans = false;

            if (! $lewatBatasLokal && $donasi->order_id && filled(config('midtrans.server_key'))) {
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
                            $expireDiMidtrans = true;
                        } elseif (in_array($trxStatus, ['settlement', 'capture'])) {
                            $paymentType = $response->json('payment_type');
                            $donasi->update([
                                'status_verifikasi' => 'terverifikasi',
                                'metode_pembayaran' => $paymentType
                                    ? 'Midtrans - ' . strtoupper(str_replace('_', ' ', $paymentType))
                                    : $donasi->metode_pembayaran,
                            ]);

                            return;
                        }
                    }
                } catch (\Throwable $e) {
                    // Abaikan jika gagal terhubung ke Midtrans saat pengecekan berkala
                }
            }

            if ($lewatBatasLokal || $expireDiMidtrans) {
                if ($donasi->bukti_pembayaran) {
                    Storage::disk('public')->delete($donasi->bukti_pembayaran);
                }
                $donasi->delete();
            }
        });
})->hourly();
