<?php

namespace App\Http\Controllers;

use App\Models\Kampanye;

class TransparansiController extends Controller
{
    public function index()
    {
        return view('transparansi.index', [
            'kampanye' => Kampanye::where('status', 'aktif')->latest()->get(),
        ]);
    }

    public function show(Kampanye $kampanye)
    {
        return view('transparansi.show', [
            'kampanye'   => $kampanye,
            'penyaluran' => $kampanye->penyaluran()->latest('tanggal')->get(),
        ]);
    }
}