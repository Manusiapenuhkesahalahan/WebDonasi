<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\LogAktivitas;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index()
    {
        $terkumpul   = (float) Donasi::where('status_verifikasi', 'terverifikasi')->sum('nominal');
        $tersalurkan = (float) Penyaluran::sum('nominal');
        $bulanIni    = Penyaluran::where('tanggal', '>=', now()->startOfMonth()->toDateString());

        return view('admin.penyaluran.index', [
            'data' => Penyaluran::with('kampanye')->latest('tanggal')->latest('id')->paginate(10),
            'stat' => [
                'saldo'       => $terkumpul - $tersalurkan,
                'kampanye'    => Kampanye::count(),
                'tersalurkan' => $tersalurkan,
                'rasio'       => $terkumpul > 0 ? round($tersalurkan / $terkumpul * 100, 1) : 0,
                'bulanIni'    => (float) (clone $bulanIni)->sum('nominal'),
                'dokumen'     => (clone $bulanIni)->count(),
            ],
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.penyaluran.create', [
            'kampanye' => Kampanye::denganTotal()->orderBy('judul')->get(),
            'dipilih'  => $request->integer('kampanye'),
        ]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'kampanye_id'      => 'required|exists:kampanye,id',
            'nominal'          => 'required|numeric|min:1',
            'tanggal'          => 'required|date',
            'penerima_manfaat' => 'required|max:150',
            'keterangan'       => 'nullable|string',
            'bukti_penyaluran' => 'required|image|max:2048',
        ]);

        $kampanye = Kampanye::findOrFail($v['kampanye_id']);

        if ($v['nominal'] > $kampanye->sisaDana()) {
            return back()->withInput()->withErrors([
                'nominal' => 'Nominal melebihi sisa dana kampanye (Rp '.number_format($kampanye->sisaDana(), 0, ',', '.').').',
            ]);
        }

        $v['bukti_penyaluran'] = $request->file('bukti_penyaluran')->store('bukti-penyaluran', 'public');
        $v['pengguna_id']      = auth()->id();

        Penyaluran::create($v);

        LogAktivitas::catat('Input penyaluran', 'Penyaluran',
            'Rp '.number_format($v['nominal'], 0, ',', '.')." untuk {$v['penerima_manfaat']} (kampanye #{$kampanye->id})");

        return redirect()->route('admin.penyaluran.index')->with('success', 'Penyaluran dana berhasil dicatat.');
    }
}
