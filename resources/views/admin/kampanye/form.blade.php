@extends('layouts.app')
@section('title', $k->exists ? 'Edit Kampanye' : 'Buat Kampanye')
@section('subtitle', 'Lengkapi informasi program penggalangan dana')

@section('content')
<form method="POST" action="{{ $k->exists ? route('admin.kampanye.update', $k) : route('admin.kampanye.store') }}"
      enctype="multipart/form-data" class="card p-6 sm:p-8 flex flex-col gap-6 max-w-3xl">
    @csrf
    @if($k->exists) @method('PUT') @endif

    <div class="flex flex-col gap-2">
        <label class="lbl" for="judul">Judul kampanye</label>
        <input id="judul" type="text" name="judul" class="field" value="{{ old('judul', $k->judul) }}" required>
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="5" class="field" required>{{ old('deskripsi', $k->deskripsi) }}</textarea>
    </div>

    <div class="flex flex-col gap-2">
        <span class="lbl">Gambar kampanye <span class="font-body text-body-sm text-light-on-surface-variant">(opsional · JPG/PNG/WEBP · maks 2 MB)</span></span>
        @if($k->gambar_url)
            <img src="{{ $k->gambar_url }}" alt="Gambar saat ini" class="w-full max-w-sm rounded-md border border-light-outline-variant aspect-video object-cover">
            <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface-variant">
                <input type="checkbox" name="hapus_gambar" value="1" class="rounded border-light-outline text-light-primary focus:ring-light-primary"> Hapus gambar saat ini
            </label>
        @endif
        <input type="file" name="gambar" id="gambar" accept="image/*" class="field">
        <img id="pratinjau" class="hidden w-full max-w-sm rounded-md border border-light-outline-variant aspect-video object-cover" alt="Pratinjau">
        <p class="font-body text-body-sm text-light-on-surface-variant">Disarankan rasio lebar 16:9 (misal 1200×675).</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="flex flex-col gap-2">
            <label class="lbl" for="target">Target dana (Rp)</label>
            <input id="target" type="number" name="target_dana" min="1" step="1000" class="field" value="{{ old('target_dana', $k->target_dana ? (int) $k->target_dana : '') }}" required>
        </div>
        <div class="flex flex-col gap-2">
            <label class="lbl" for="mulai">Tanggal mulai</label>
            <input id="mulai" type="date" name="tanggal_mulai" class="field" value="{{ old('tanggal_mulai', optional($k->tanggal_mulai)->format('Y-m-d')) }}" required>
        </div>
        <div class="flex flex-col gap-2">
            <label class="lbl" for="selesai">Tanggal selesai</label>
            <input id="selesai" type="date" name="tanggal_selesai" class="field" value="{{ old('tanggal_selesai', optional($k->tanggal_selesai)->format('Y-m-d')) }}" required>
        </div>
    </div>

    @if($k->exists)
        <div class="flex flex-col gap-2 sm:max-w-xs">
            <label class="lbl" for="status">Status</label>
            <select id="status" name="status" class="field">
                <option value="aktif" @selected(old('status', $k->status) === 'aktif')>Aktif</option>
                <option value="selesai" @selected(old('status', $k->status) === 'selesai')>Selesai</option>
            </select>
        </div>
    @endif

    <div class="flex flex-wrap gap-3 pt-2">
        <button class="btn btn-primary">Simpan Kampanye</button>
        <a href="{{ route('admin.kampanye.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
<script>
    document.getElementById('gambar').addEventListener('change', e => {
        const f = e.target.files[0], img = document.getElementById('pratinjau');
        if (!f) { img.classList.add('hidden'); return; }
        img.src = URL.createObjectURL(f); img.classList.remove('hidden');
    });
</script>
@endsection
