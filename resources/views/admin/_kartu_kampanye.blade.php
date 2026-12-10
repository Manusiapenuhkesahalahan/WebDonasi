@php
    $terkumpul = (float) ($k->terkumpul ?? 0);
    $pct    = $k->persentase($terkumpul);
    $aktif  = $k->status === 'aktif';
    $hampir = $aktif && $pct >= 80;
@endphp
<article class="card overflow-hidden flex flex-col">
    @if($k->gambar_url)
        <img src="{{ $k->gambar_url }}" alt="{{ $k->judul }}" class="w-full h-44 object-cover" loading="lazy" decoding="async">
    @else
        <div class="w-full h-44 bg-light-surface-container-high flex items-center justify-center text-light-outline">
            <span class="material-symbols-outlined text-[48px]">image</span>
        </div>
    @endif
    <div class="p-5 flex flex-col gap-4 flex-1">
        <div class="flex items-center justify-between gap-2">
            @if($hampir)<span class="badge badge-warning">Hampir Selesai</span>
            @else<x-status :s="$k->status" />@endif
            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                {{ $aktif ? $k->sisaHari().' hari lagi' : 'Berakhir '.$k->tanggal_selesai->translatedFormat('d M Y') }}
            </span>
        </div>
        <h3 class="font-title text-title-md text-light-on-surface">{{ \Illuminate\Support\Str::limit($k->judul, 70) }}</h3>
        <div class="flex flex-col gap-1.5">
            <div class="bar"><div style="width: {{ $pct }}%"></div></div>
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-mono-sm text-light-primary tabular-nums">@rupiah($terkumpul)</span>
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $pct }}% dari @rupiah($k->target_dana)</span>
            </div>
        </div>
        <div class="flex items-center gap-2 mt-auto pt-1">
            <a href="{{ route('admin.kampanye.edit', $k) }}" class="btn btn-outline btn-sm flex-1">Edit Program</a>
            <a href="{{ route('admin.penyaluran.create', ['kampanye' => $k->id]) }}" class="btn btn-primary btn-sm flex-1">Salurkan</a>
            <form method="POST" action="{{ route('admin.kampanye.destroy', $k) }}" onsubmit="return confirm('Hapus kampanye ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline btn-sm !px-2.5 text-light-error" title="Hapus" aria-label="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
            </form>
        </div>
    </div>
</article>
