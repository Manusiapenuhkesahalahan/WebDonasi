@extends('layouts.app')
@section('title', 'Donasi Masuk')
@section('subtitle', 'Pantau pembayaran donasi yang masuk otomatis lewat Midtrans')

@section('content')
@php($tab = ['terverifikasi' => 'Berhasil', 'menunggu' => 'Menunggu Bayar', 'ditolak' => 'Gagal'])

<section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar -mx-1 px-1">
        @foreach($tab as $kode => $label)
            <a href="{{ route('admin.donasi.index', array_filter(['status' => $kode, 'q' => $q])) }}"
               class="chip {{ $status === $kode ? 'chip-on' : '' }}">{{ $label }} ({{ $hitung[$kode] }})</a>
        @endforeach
    </div>
    <form method="GET" class="relative w-full lg:w-80">
        <input type="hidden" name="status" value="{{ $status }}">
        <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari donatur, kampanye, atau ID pesanan..." class="field !pl-10">
    </form>
</section>

<section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <div class="xl:col-span-8 flex flex-col gap-4">
        <div class="w-full overflow-x-auto card">
            <table class="w-full text-left border-collapse min-w-[620px]">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="th">Donatur</th>
                        <th class="th">Program &amp; Metode</th>
                        <th class="th text-right">Nominal</th>
                        <th class="th">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($data as $d)
                        @php($sel = $dipilih && $dipilih->id === $d->id)
                        <tr onclick="location.href='{{ route('admin.donasi.index', array_filter(['status' => $status, 'q' => $q, 'lihat' => $d->id])) }}'"
                            class="cursor-pointer transition-colors duration-state-change {{ $sel ? 'bg-light-surface-container' : 'hover:bg-light-surface-container-low' }}">
                            <td class="px-5 py-4">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-sm text-light-on-surface">{{ $d->donatur->nama }}</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $d->kode }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-col">
                                    <span class="font-body text-body-md text-light-on-surface">{{ \Illuminate\Support\Str::limit($d->kampanye->judul, 34) }}</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $d->metode_pembayaran }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right"><span class="money">@rupiah($d->nominal)</span></td>
                            <td class="px-5 py-4"><x-status :s="$d->status_verifikasi" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-12 text-center font-body text-body-md text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-[40px] text-light-primary block mx-auto mb-1">inbox</span>
                            Belum ada donasi pada tab ini.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $data->links() }}
    </div>

    <aside class="xl:col-span-4 card p-6 flex flex-col gap-5 xl:sticky xl:top-24">
        @if($dipilih)
            @php($d = $dipilih)
            <header class="flex items-start justify-between gap-3">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $d->kode }}</span>
                    <h2 class="font-headline text-headline-sm truncate">{{ $d->donatur->nama }}</h2>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $d->created_at->translatedFormat('d M Y') }} • {{ $d->created_at->format('H:i') }} WIB</span>
                </div>
                <x-status :s="$d->status_verifikasi" />
            </header>

            <dl class="flex flex-col divide-y divide-light-outline-variant">
                <div class="py-3 first:pt-0"><dt class="font-label text-label-md text-light-on-surface-variant">Program Tujuan</dt>
                    <dd class="font-body text-body-md text-light-on-surface">{{ $d->kampanye->judul }}</dd></div>
                <div class="py-3"><dt class="font-label text-label-md text-light-on-surface-variant">Metode Bayar</dt>
                    <dd class="font-body text-body-md text-light-on-surface">{{ $d->metode_pembayaran }}</dd></div>
                <div class="py-3 last:pb-0"><dt class="font-label text-label-md text-light-on-surface-variant">Nominal</dt>
                    <dd class="font-mono text-mono-md text-light-primary tabular-nums">@rupiah($d->nominal)</dd></div>
            </dl>

            @if($d->bukti_pembayaran)
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md text-light-on-surface-variant">Bukti Transfer Terlampir</span>
                    <a href="{{ asset('storage/'.$d->bukti_pembayaran) }}" target="_blank" rel="noopener">
                        <img src="{{ asset('storage/'.$d->bukti_pembayaran) }}" alt="Bukti transfer" class="w-full max-h-72 object-contain rounded-md border border-light-outline-variant bg-light-surface-container-low">
                    </a>
                </div>
            @else
                <div class="flex items-start gap-3 px-4 py-3 rounded-md bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[20px] text-light-primary">bolt</span>
                    <div class="font-body text-body-md text-light-on-surface-variant">
                        <p>Pembayaran otomatis via Midtrans{!! $d->jenis_pembayaran ? ' · <strong>'.e($d->jenis_pembayaran).'</strong>' : '' !!}.</p>
                        @if($d->order_id)<p class="font-mono text-mono-sm mt-1 break-all">{{ $d->order_id }}</p>@endif
                        <p class="mt-1">Status diperbarui otomatis oleh sistem.</p>
                    </div>
                </div>
            @endif

            @if($d->status_verifikasi === 'menunggu' && !$d->order_id)
                <form method="POST" action="{{ route('admin.donasi.verifikasi', $d) }}" class="flex flex-col gap-3">
                    @csrf @method('PATCH')
                    <input type="text" name="catatan" class="field" placeholder="Catatan untuk donatur (opsional)">
                    <div class="grid grid-cols-2 gap-3">
                        <button name="status" value="ditolak" class="btn btn-danger" onclick="return confirm('Tolak donasi ini?')">
                            <span class="material-symbols-outlined text-[18px]">close</span> Tolak
                        </button>
                        <button name="status" value="terverifikasi" class="btn btn-primary">
                            <span class="material-symbols-outlined text-[18px]">check</span> Verifikasi
                        </button>
                    </div>
                </form>
            @elseif($d->status_verifikasi === 'menunggu')
                <p class="font-body text-body-sm text-light-on-surface-variant">Menunggu donatur menyelesaikan pembayaran di Midtrans.</p>
            @else
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    {{ $d->status_verifikasi === 'terverifikasi' ? 'Pembayaran berhasil' : 'Pembayaran gagal' }}
                    {{ $d->verifikator ? 'oleh '.$d->verifikator->nama : ($d->order_id ? 'otomatis oleh sistem' : '') }}
                    @if($d->tanggal_verifikasi) pada {{ $d->tanggal_verifikasi->translatedFormat('d M Y') }}@endif.
                    @if($d->catatan)<br>Catatan: {{ $d->catatan }}@endif
                </p>
            @endif
        @else
            <div class="text-center py-10 text-light-on-surface-variant">
                <span class="material-symbols-outlined text-[40px] text-light-primary">fact_check</span>
                <p class="font-body text-body-md mt-2">Pilih donasi di tabel untuk melihat detailnya.</p>
            </div>
        @endif
    </aside>
</section>
@endsection
