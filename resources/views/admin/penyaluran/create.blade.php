@extends('layouts.app')
@section('title', 'Catat Penyaluran')
@section('subtitle', 'Catat distribusi dana dan unggah bukti penyaluran')

@section('content')
<form method="POST" action="{{ route('admin.penyaluran.store') }}" enctype="multipart/form-data" class="card p-6 sm:p-8 flex flex-col gap-6 max-w-3xl">
    @csrf
    <div class="flex flex-col gap-2">
        <label class="lbl" for="kampanye_id">Program kampanye</label>
        <select id="kampanye_id" name="kampanye_id" class="field" required>
            <option value="">-- Pilih kampanye --</option>
            @foreach($kampanye as $k)
                @php($sisa = (float) ($k->terkumpul ?? 0) - (float) ($k->tersalurkan ?? 0))
                <option value="{{ $k->id }}" @selected((int) old('kampanye_id', $dipilih) === $k->id)>{{ $k->judul }} — sisa dana Rp {{ number_format($sisa, 0, ',', '.') }}</option>
            @endforeach
        </select>
        <p class="font-body text-body-sm text-light-on-surface-variant">Nominal penyaluran tidak boleh melebihi sisa dana kampanye.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex flex-col gap-2">
            <label class="lbl" for="nominal">Nominal (Rp)</label>
            <input id="nominal" type="number" name="nominal" min="1" class="field" value="{{ old('nominal') }}" required>
        </div>
        <div class="flex flex-col gap-2">
            <label class="lbl" for="tanggal">Tanggal penyaluran</label>
            <input id="tanggal" type="date" name="tanggal" class="field" value="{{ old('tanggal', now()->toDateString()) }}" required>
        </div>
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="penerima">Penerima manfaat</label>
        <input id="penerima" type="text" name="penerima_manfaat" class="field" value="{{ old('penerima_manfaat') }}" required>
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3" class="field">{{ old('keterangan') }}</textarea>
    </div>
    <div class="flex flex-col gap-2">
        <label class="lbl" for="bukti">Bukti penyaluran <span class="font-body text-body-sm text-light-on-surface-variant">(gambar · maks 2 MB)</span></label>
        <input id="bukti" type="file" name="bukti_penyaluran" accept="image/*" class="field" required>
        <img id="pratinjau" class="hidden w-full max-w-sm rounded-md border border-light-outline-variant" alt="Pratinjau">
    </div>
    <div class="flex flex-wrap gap-3 pt-2">
        <button class="btn btn-primary">Simpan Penyaluran</button>
        <a href="{{ route('admin.penyaluran.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
<script>
    document.getElementById('bukti').addEventListener('change', e => {
        const f = e.target.files[0], img = document.getElementById('pratinjau');
        if (!f) { img.classList.add('hidden'); return; }
        img.src = URL.createObjectURL(f); img.classList.remove('hidden');
    });
</script>
@endsection
