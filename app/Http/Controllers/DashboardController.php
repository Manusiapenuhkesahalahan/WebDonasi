<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\LogAktivitas;
use App\Models\Penyaluran;

class DashboardController extends Controller
{
    public function index()
    {
        $verifikasi  = fn () => Donasi::where('status_verifikasi', 'terverifikasi');
        $terkumpul   = (float) $verifikasi()->sum('nominal');
        $tersalurkan = (float) Penyaluran::sum('nominal');

        $mulaiBulan = now()->startOfMonth();
        $bulanIni   = (float) $verifikasi()->where('tanggal_donasi', '>=', $mulaiBulan->toDateString())->sum('nominal');
        $bulanLalu  = (float) $verifikasi()
            ->whereBetween('tanggal_donasi', [$mulaiBulan->copy()->subMonth()->toDateString(), $mulaiBulan->copy()->subDay()->toDateString()])
            ->sum('nominal');

        $menunggu = Donasi::where('status_verifikasi', 'menunggu');

        return view('admin.dashboard', [
            'stat' => [
                'terkumpul'     => $terkumpul,
                'pertumbuhan'   => $bulanLalu > 0 ? round(($bulanIni - $bulanLalu) / $bulanLalu * 100, 1) : null,
                'bulanIni'      => $bulanIni,
                'menungguJml'   => (clone $menunggu)->count(),
                'menungguNilai' => (float) (clone $menunggu)->sum('nominal'),
                'tersalurkan'   => $tersalurkan,
                'rasio'         => $terkumpul > 0 ? round($tersalurkan / $terkumpul * 100, 1) : 0,
                'aktif'         => Kampanye::where('status', 'aktif')->count(),
                'mendekati'     => Kampanye::hampirTercapai()->count(),
            ],
            'tren'    => $this->trenTujuhHari(),
            'log'     => LogAktivitas::with('pengguna')->latest('waktu')->latest('id')->take(4)->get(),
            'antrean' => Donasi::with(['donatur', 'kampanye'])->latest()->take(6)->get(),
            'midtransAktif' => filled(config('midtrans.server_key')) && filled(config('midtrans.client_key')),
        ]);
    }

    /** Donasi terverifikasi per hari, 7 hari terakhir. */
    private function trenTujuhHari(): array
    {
        $hari = collect(range(6, 0))->map(fn ($i) => now()->startOfDay()->subDays($i));

        $per = Donasi::where('status_verifikasi', 'terverifikasi')
            ->where('tanggal_donasi', '>=', $hari->first()->toDateString())
            ->get(['nominal', 'tanggal_donasi'])
            ->groupBy(fn ($d) => $d->tanggal_donasi->format('Y-m-d'))
            ->map(fn ($g) => $g->sum(fn ($d) => (float) $d->nominal));

        $nilai  = $hari->map(fn ($h) => (float) ($per[$h->format('Y-m-d')] ?? 0));
        $maks   = max($nilai->max(), 1);
        $puncak = $nilai->max() > 0 ? $nilai->search($nilai->max()) : null;

        return [
            'hari'       => $hari->map(fn ($h) => mb_substr($h->translatedFormat('D'), 0, 3))->all(),
            'nilai'      => $nilai->all(),
            'persen'     => $nilai->map(fn ($v) => max(4, (int) round($v / $maks * 100)))->all(),
            'total'      => $nilai->sum(),
            'puncak'     => $puncak,
            'namaPuncak' => $puncak !== null ? $hari[$puncak]->translatedFormat('l') : null,
        ];
    }
}
