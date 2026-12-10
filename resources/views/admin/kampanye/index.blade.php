@extends('layouts.app')
@section('title', 'Kampanye')
@section('subtitle', 'Kelola program penggalangan dana aktif, target, dan status publikasi')

@section('content')
@php($tab = ['semua' => 'Semua', 'aktif' => 'Aktif', 'hampir' => 'Hampir Selesai', 'selesai' => 'Selesai'])

<section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar -mx-1 px-1">
        @foreach($tab as $kode => $label)
            <a href="{{ route('admin.kampanye.index', array_filter(['status' => $kode === 'semua' ? null : $kode, 'q' => $q])) }}"
               class="chip {{ $filter === $kode ? 'chip-on' : '' }}">{{ $label }} ({{ $hitung[$kode] }})</a>
        @endforeach
    </div>
    <form method="GET" class="relative w-full lg:w-80">
        @if($filter !== 'semua')<input type="hidden" name="status" value="{{ $filter }}">@endif
        <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul kampanye..." class="field !pl-10">
    </form>
</section>

<section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($data as $k)
        @include('admin._kartu_kampanye', ['k' => $k])
    @empty
        <div class="md:col-span-2 xl:col-span-3 card p-10 text-center text-light-on-surface-variant">
            <span class="material-symbols-outlined text-[44px] text-light-primary">campaign</span>
            <p class="font-body text-body-md mt-2 mb-4">Belum ada kampanye yang cocok.</p>
            <a href="{{ route('admin.kampanye.create') }}" class="btn btn-primary">Buat Kampanye</a>
        </div>
    @endforelse
</section>

{{ $data->links() }}
@endsection
