<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $modul = $request->modul;
        $q     = trim((string) $request->q);

        $data = LogAktivitas::with('pengguna')
            ->when($modul, fn ($w) => $w->where('modul', $modul))
            ->when($q !== '', function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->where('aktivitas', 'like', "%{$q}%")
                      ->orWhere('keterangan', 'like', "%{$q}%")
                      ->orWhereHas('pengguna', fn ($p) => $p->where('nama', 'like', "%{$q}%"));
                });
            })
            ->latest('waktu')->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.log', [
            'data'   => $data,
            'modul'  => $modul,
            'q'      => $q,
            'moduls' => LogAktivitas::select('modul')->distinct()->orderBy('modul')->pluck('modul'),
        ]);
    }
}
