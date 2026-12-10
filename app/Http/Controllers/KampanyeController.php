<?php

namespace App\Http\Controllers;

use App\Models\Kampanye;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KampanyeController extends Controller
{
    public function index(Request $request)
    {
        $filter = in_array($request->status, ['aktif', 'hampir', 'selesai']) ? $request->status : 'semua';
        $q      = trim((string) $request->q);

        $data = Kampanye::denganTotal()
            ->when($filter === 'aktif', fn ($w) => $w->where('status', 'aktif'))
            ->when($filter === 'selesai', fn ($w) => $w->where('status', 'selesai'))
            ->when($filter === 'hampir', fn ($w) => $w->hampirTercapai())
            ->when($q !== '', fn ($w) => $w->where('judul', 'like', "%{$q}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('admin.kampanye.index', [
            'data'   => $data,
            'filter' => $filter,
            'q'      => $q,
            'hitung' => [
                'semua'   => Kampanye::count(),
                'aktif'   => Kampanye::where('status', 'aktif')->count(),
                'hampir'  => Kampanye::hampirTercapai()->count(),
                'selesai' => Kampanye::where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.kampanye.form', ['k' => new Kampanye()]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'judul'           => 'required|max:255',
            'deskripsi'       => 'required',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'target_dana'     => 'required|numeric|min:1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        unset($v['gambar']);
        $gambar = $request->hasFile('gambar')
            ? $request->file('gambar')->store('kampanye', 'public')
            : null;

        $k = Kampanye::create($v + [
            'pengguna_id' => auth()->id(),
            'status'      => 'aktif',
            'gambar'      => $gambar,
        ]);

        LogAktivitas::catat('Tambah kampanye', 'Kampanye', "Kampanye baru: {$k->judul}");

        return redirect()->route('admin.kampanye.index')->with('success', 'Kampanye berhasil dibuat.');
    }

    public function edit(Kampanye $kampanye)
    {
        return view('admin.kampanye.form', ['k' => $kampanye]);
    }

    public function update(Request $request, Kampanye $kampanye)
    {
        $v = $request->validate([
            'judul'           => 'required|max:255',
            'deskripsi'       => 'required',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'target_dana'     => 'required|numeric|min:1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status'          => 'required|in:aktif,selesai',
        ]);

        unset($v['gambar']);

        if ($request->hasFile('gambar')) {
            $this->hapusFile($kampanye->gambar);
            $v['gambar'] = $request->file('gambar')->store('kampanye', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            $this->hapusFile($kampanye->gambar);
            $v['gambar'] = null;
        }

        $kampanye->update($v);

        LogAktivitas::catat('Ubah kampanye', 'Kampanye', "Kampanye #{$kampanye->id}: {$kampanye->judul}");

        return redirect()->route('admin.kampanye.index')->with('success', 'Kampanye berhasil diperbarui.');
    }

    public function destroy(Kampanye $kampanye)
    {
        if ($kampanye->donasi()->exists() || $kampanye->penyaluran()->exists()) {
            return back()->withErrors(['hapus' => 'Kampanye tidak dapat dihapus karena sudah memiliki donasi/penyaluran.']);
        }

        $judul = $kampanye->judul;
        $this->hapusFile($kampanye->gambar);
        $kampanye->delete();

        LogAktivitas::catat('Hapus kampanye', 'Kampanye', "Kampanye dihapus: {$judul}");

        return back()->with('success', 'Kampanye berhasil dihapus.');
    }

    private function hapusFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
