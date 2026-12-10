<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class DonasiController extends Controller
{
    public function index(Request $request)
    {
        $lihat  = $request->filled('lihat') ? Donasi::with(['donatur', 'kampanye', 'verifikator'])->find($request->lihat) : null;
        $status = in_array($request->status, ['menunggu', 'terverifikasi', 'ditolak'])
            ? $request->status
            : ($lihat?->status_verifikasi ?? 'terverifikasi');
        $q = trim((string) $request->q);

        $hitung = Donasi::selectRaw('status_verifikasi, COUNT(*) as jml')->groupBy('status_verifikasi')->pluck('jml', 'status_verifikasi');

        $data = Donasi::with(['donatur', 'kampanye'])
            ->where('status_verifikasi', $status)
            ->when($q !== '', function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->whereHas('donatur', fn ($d) => $d->where('nama', 'like', "%{$q}%"))
                      ->orWhereHas('kampanye', fn ($k) => $k->where('judul', 'like', "%{$q}%"))
                      ->orWhere('order_id', 'like', "%{$q}%");
                    if (ctype_digit($q)) {
                        $x->orWhere('id', (int) $q);
                    }
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.donasi.index', [
            'data'    => $data,
            'status'  => $status,
            'q'       => $q,
            'dipilih' => $lihat ?? $data->first(),
            'hitung'  => [
                'menunggu'      => (int) ($hitung['menunggu'] ?? 0),
                'terverifikasi' => (int) ($hitung['terverifikasi'] ?? 0),
                'ditolak'       => (int) ($hitung['ditolak'] ?? 0),
            ],
        ]);
    }

    public function verifikasi(Request $request, Donasi $donasi)
    {
        $v = $request->validate([
            'status'  => 'required|in:terverifikasi,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        if ($donasi->status_verifikasi !== 'menunggu') {
            return back()->withErrors(['status' => 'Donasi ini sudah diproses sebelumnya.']);
        }

        if ($donasi->order_id) {
            return back()->withErrors(['status' => 'Donasi ini dibayar otomatis lewat Midtrans dan diverifikasi oleh sistem.']);
        }

        $donasi->update([
            'status_verifikasi'  => $v['status'],
            'catatan'            => $v['catatan'] ?? null,
            'diverifikasi_oleh'  => auth()->id(),
            'tanggal_verifikasi' => now()->toDateString(),
        ]);

        LogAktivitas::catat('Verifikasi donasi', 'Donasi', "Donasi {$donasi->kode} -> {$v['status']}");

        return back()->with('success', 'Status donasi '.$donasi->kode.' berhasil diperbarui.');
    }
}
