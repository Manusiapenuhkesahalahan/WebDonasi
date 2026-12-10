<?php

namespace Database\Seeders;

use App\Models\MetodePembayaran;
use Illuminate\Database\Seeder;

class MetodePembayaranSeeder extends Seeder
{
    /** Data contoh. Ganti dengan rekening/QRIS yayasan lewat menu Admin > Metode Bayar. */
    public function run(): void
    {
        MetodePembayaran::firstOrCreate(
            ['jenis' => 'qris', 'nama' => 'QRIS'],
            [
                'atas_nama' => 'Yayasan Contoh',
                'petunjuk'  => "Buka aplikasi e-wallet/mobile banking, pilih Scan QR, lalu scan kode di atas.\nMasukkan nominal sesuai donasi Anda.",
                'urutan'    => 0,
            ]
        );
        MetodePembayaran::firstOrCreate(
            ['jenis' => 'bank', 'nama' => 'Bank BCA'],
            [
                'nomor'     => '1234567890',
                'atas_nama' => 'Yayasan Contoh',
                'petunjuk'  => 'Transfer sesuai nominal donasi, lalu simpan bukti transfer untuk diunggah.',
                'urutan'    => 1,
            ]
        );
        MetodePembayaran::firstOrCreate(
            ['jenis' => 'ewallet', 'nama' => 'DANA'],
            [
                'nomor'     => '081234567890',
                'atas_nama' => 'Yayasan Contoh',
                'petunjuk'  => 'Kirim ke nomor DANA di atas, lalu simpan bukti pembayaran.',
                'urutan'    => 2,
            ]
        );
    }
}
