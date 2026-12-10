<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class DonasiApiController extends Controller
{
    public function store(Request $request)
    {
        $v = $request->validate([
            'kampanye_id'          => 'required|exists:kampanye,id',
            'nominal'              => 'required|numeric|min:10000',
            // Pilih salah satu: id metode (disarankan, dari GET /api/metode-pembayaran) atau nama metode
            'metode_pembayaran_id' => 'required_without:metode_pembayaran|nullable|exists:metode_pembayaran,id',
            'metode_pembayaran'    => 'required_without:metode_pembayaran_id|nullable|string|max:50',
            'bukti_pembayaran'     => 'required|image|max:2048',
        ]);

        $kampanye = Kampanye::findOrFail($v['kampanye_id']);
        if ($kampanye->status !== 'aktif') {
            return response()->json(['message' => 'Kampanye sudah tidak aktif.'], 422);
        }

        $namaMetode = !empty($v['metode_pembayaran_id'])
            ? MetodePembayaran::findOrFail($v['metode_pembayaran_id'])->nama
            : $v['metode_pembayaran'];

        $donasi = Donasi::create([
            'pengguna_id'       => $request->user()->id,
            'kampanye_id'       => $v['kampanye_id'],
            'nominal'           => $v['nominal'],
            'metode_pembayaran' => $namaMetode,
            'bukti_pembayaran'  => $request->file('bukti_pembayaran')->store('bukti-donasi', 'public'),
            'tanggal_donasi'    => now()->toDateString(),
            'status_verifikasi' => 'menunggu',
        ]);

        return response()->json($donasi, 201);
    }

    public function riwayat(Request $request)
    {
        return Donasi::with('kampanye:id,judul')
            ->where('pengguna_id', $request->user()->id)
            ->latest()
            ->get();
    }
}
