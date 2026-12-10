@extends('layouts.portal')
@section('title', 'Kampanye')

@section('content')
@php($tab = ['semua' => 'Semua', 'mendesak' => 'Mendesak', 'hampir' => 'Hampir Target', 'selesai' => 'Selesai'])

<section class="flex flex-col gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-md">Kampanye Donasi</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Temukan dan dukung program yang paling dekat dengan hati Anda.</p>
    </div>

    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
            @foreach($tab as $kode => $label)
                <a href="{{ route('portal.kampanye.index', array_filter(['filter' => $kode === 'semua' ? null : $kode, 'q' => $q])) }}"
                   class="chip {{ $filter === $kode ? 'chip-on' : '' }}">{{ $label }} ({{ $hitung[$kode] }})</a>
            @endforeach
        </div>
        <form method="GET" class="relative w-full lg:w-80">
            @if($filter !== 'semua')<input type="hidden" name="filter" value="{{ $filter }}">@endif
            <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari kampanye..." class="field !pl-10">
        </form>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    @forelse($data as $k)
        @include('portal._kartu', ['k' => $k])
    @empty
        <div class="md:col-span-2 lg:col-span-3 card p-10 text-center text-light-on-surface-variant">
            <span class="material-symbols-outlined text-[44px] text-light-primary">search_off</span>
            <p class="font-body text-body-md mt-2">Tidak ada kampanye yang cocok.</p>
        </div>
    @endforelse
</section>

{{ $data->links() }}
@endsection

@push('scripts')
@include('portal._poll_kartu')
@endpush
