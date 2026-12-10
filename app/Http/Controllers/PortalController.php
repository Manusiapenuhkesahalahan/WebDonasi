<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function beranda()
    {
        $kampanye = $this->kampanyeQuery()
            ->where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $stat = [
            'terkumpul'   => (float) Donasi::where('status_verifikasi', 'terverifikasi')->sum('nominal'),
            'tersalurkan' => (float) Penyaluran::sum('nominal'),
            'donatur'     => Donasi::where('status_verifikasi', 'terverifikasi')->distinct()->count('pengguna_id'),
            'kampanye'    => Kampanye::where('status', 'aktif')->count(),
        ];

        return view('portal.beranda', compact('kampanye', 'stat'));
    }

    public function kampanyeIndex(Request $request)
    {
        $filter = in_array($request->filter, ['mendesak', 'hampir', 'selesai']) ? $request->filter : 'semua';
        $q      = trim((string) $request->q);
        $batas  = now()->addDays(7)->toDateString();

        $data = $this->kampanyeQuery()
            ->when($filter === 'semua', fn ($w) => $w->where('status', 'aktif'))
            ->when($filter === 'mendesak', fn ($w) => $w->where('status', 'aktif')->whereDate('tanggal_selesai', '<=', $batas))
            ->when($filter === 'hampir', fn ($w) => $w->hampirTercapai())
            ->when($filter === 'selesai', fn ($w) => $w->where('status', 'selesai'))
            ->when($q !== '', fn ($w) => $w->where('judul', 'like', "%{$q}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('portal.kampanye.index', [
            'data'   => $data,
            'filter' => $filter,
            'q'      => $q,
            'hitung' => [
                'semua'    => Kampanye::where('status', 'aktif')->count(),
                'mendesak' => Kampanye::where('status', 'aktif')->whereDate('tanggal_selesai', '<=', $batas)->count(),
                'hampir'   => Kampanye::hampirTercapai()->count(),
                'selesai'  => Kampanye::where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function cara()
    {
        return view('portal.cara');
    }

    public function kampanyeShow(Kampanye $kampanye)
    {
        $terverifikasi = $kampanye->donasi()->where('status_verifikasi', 'terverifikasi');

        return view('portal.kampanye.show', [
            'kampanye'      => $kampanye,
            'donasiTerbaru' => (clone $terverifikasi)->with('donatur')->latest()->take(10)->get(),
            'jumlahDonatur' => (clone $terverifikasi)->distinct()->count('pengguna_id'),
            'penyaluran'    => $kampanye->penyaluran()->latest('tanggal')->get(),
        ]);
    }

    /** Query kampanye + total terkumpul & tersalurkan (hemat query). */
    private function kampanyeQuery()
    {
        return Kampanye::withSum(
            ['donasi as terkumpul' => fn ($q) => $q->where('status_verifikasi', 'terverifikasi')],
            'nominal'
        )->withSum('penyaluran as tersalurkan', 'nominal');
    }
}
