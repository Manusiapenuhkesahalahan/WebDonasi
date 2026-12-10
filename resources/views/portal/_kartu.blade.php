@php
    $terkumpul = (float) ($k->terkumpul ?? 0);
    $pct   = $k->persentase($terkumpul);
    $aktif = $k->status === 'aktif';
@endphp
<article class="card overflow-hidden flex flex-col h-full" data-kampanye="{{ $k->id }}">
    <a href="{{ route('portal.kampanye.show', $k) }}" class="block relative aspect-video overflow-hidden bg-light-surface-container-high">
        @if($k->gambar_url)
            <img src="{{ $k->gambar_url }}" alt="{{ $k->judul }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
        @else
            <div class="w-full h-full flex items-center justify-center text-light-outline"><span class="material-symbols-outlined text-[52px]">volunteer_activism</span></div>
        @endif
        @unless($aktif)<span class="absolute top-3 left-3 badge badge-muted">Selesai</span>@endunless
    </a>
    <div class="p-4 flex flex-col gap-3 flex-1">
        <header class="flex flex-col gap-1">
            <div class="flex items-center justify-between gap-2">
                @if($aktif && $k->sisaHari() <= 7)<span class="badge badge-warning">Mendesak</span>
                @else<span class="font-label text-label-md text-light-primary">Program Donasi</span>@endif
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $aktif ? $k->sisaHari().' hari lagi' : 'Telah selesai' }}</span>
            </div>
            <h3 class="font-title text-title-md text-light-on-surface text-balance">
                <a href="{{ route('portal.kampanye.show', $k) }}" class="hover:text-light-primary">{{ \Illuminate\Support\Str::limit($k->judul, 64) }}</a>
            </h3>
        </header>
        <div class="flex flex-col gap-1.5 mt-auto">
            <div class="bar"><div data-bar style="width: {{ $pct }}%"></div></div>
            <div class="flex items-center justify-between gap-2">
                <span data-terkumpul class="font-mono text-mono-sm text-light-primary tabular-nums">@rupiah($terkumpul)</span>
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums"><span data-pct>{{ $pct }}%</span> dari @rupiah($k->target_dana)</span>
            </div>
        </div>
        @if($aktif)
            <a href="{{ route('donatur.donasi.create', ['kampanye' => $k->id]) }}" class="btn btn-primary w-full">Donasi Sekarang</a>
        @else
            <a href="{{ route('portal.kampanye.show', $k) }}" class="btn btn-outline w-full">Lihat Laporan</a>
        @endif
    </div>
</article>
