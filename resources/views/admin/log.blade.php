@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('subtitle', 'Catatan audit seluruh perubahan kampanye, verifikasi, dan penyaluran')

@section('content')
<section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar -mx-1 px-1">
        <a href="{{ route('admin.log.index', array_filter(['q' => $q])) }}" class="chip {{ !$modul ? 'chip-on' : '' }}">Semua</a>
        @foreach($moduls as $m)
            <a href="{{ route('admin.log.index', array_filter(['modul' => $m, 'q' => $q])) }}" class="chip {{ $modul === $m ? 'chip-on' : '' }}">{{ $m }}</a>
        @endforeach
    </div>
    <form method="GET" class="relative w-full lg:w-80">
        @if($modul)<input type="hidden" name="modul" value="{{ $modul }}">@endif
        <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari pelaku atau aktivitas..." class="field !pl-10">
    </form>
</section>

<section class="w-full overflow-x-auto card">
    <table class="w-full text-left border-collapse min-w-[760px]">
        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
            <tr><th class="th">Waktu</th><th class="th">Pelaku</th><th class="th">Kategori</th><th class="th">Aktivitas</th><th class="th">Keterangan</th></tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
            @forelse($data as $l)
                <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <td class="px-5 py-4 font-mono text-mono-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $l->waktu->translatedFormat('d M Y, H:i') }}</td>
                    <td class="px-5 py-4 font-title text-title-sm text-light-on-surface whitespace-nowrap">{{ $l->pengguna->nama }}</td>
                    <td class="px-5 py-4"><span class="badge badge-muted">{{ $l->modul }}</span></td>
                    <td class="td text-light-on-surface">{{ $l->aktivitas }}</td>
                    <td class="px-5 py-4 font-mono text-mono-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($l->keterangan, 80) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-12 text-center font-body text-body-md text-light-on-surface-variant">Belum ada aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
{{ $data->links() }}
@endsection
