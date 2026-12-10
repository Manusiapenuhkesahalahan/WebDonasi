<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Penyaluran;

class KampanyeApiController extends Controller
{
    /** Daftar kampanye aktif beserta progres dana. */
    public function index()
    {
        return Kampanye::where('status', 'aktif')->latest()->get()->map(fn ($k) => [
            'id'               => $k->id,
            'judul'            => $k->judul,
            'deskripsi'        => $k->deskripsi,
            'gambar_url'       => $k->gambar_url,
            'target_dana'      => (float) $k->target_dana,
            'dana_terkumpul'   => $k->danaTerkumpul(),
            'dana_tersalurkan' => $k->danaTersalurkan(),
            'tanggal_selesai'  => $k->tanggal_selesai->toDateString(),
        ]);
    }

    public function show(Kampanye $kampanye)
    {
        return response()->json($kampanye);
    }

    /** Statistik keseluruhan (untuk beranda web). */
    public function statistik()
    {
        return response()->json([
            'total_terkumpul'   => (float) Donasi::where('status_verifikasi', 'terverifikasi')->sum('nominal'),
            'total_tersalurkan' => (float) Penyaluran::sum('nominal'),
            'jumlah_donatur'    => Donasi::where('status_verifikasi', 'terverifikasi')->distinct()->count('pengguna_id'),
            'kampanye_aktif'    => Kampanye::where('status', 'aktif')->count(),
        ]);
    }

    /** Endpoint real-time: dipanggil berkala oleh web & aplikasi mobile. */
    public function ringkasan(Kampanye $kampanye)
    {
        return response()->json([
            'dana_terkumpul'   => $kampanye->danaTerkumpul(),
            'dana_tersalurkan' => $kampanye->danaTersalurkan(),
            'sisa_dana'        => $kampanye->sisaDana(),
            'diperbarui'       => now()->toIso8601String(),
        ]);
    }

    /** Laporan penyaluran dana beserta bukti. */
    public function penyaluran(Kampanye $kampanye)
    {
        return $kampanye->penyaluran()->latest('tanggal')->get()->map(fn ($p) => [
            'id'               => $p->id,
            'tanggal'          => $p->tanggal->toDateString(),
            'nominal'          => (float) $p->nominal,
            'penerima_manfaat' => $p->penerima_manfaat,
            'keterangan'       => $p->keterangan,
            'bukti'            => asset('storage/'.$p->bukti_penyaluran),
        ]);
    }
}
