@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan donasi, verifikasi, dan penyaluran dana Yayasan Berbagi')

@section('content')
@unless($midtransAktif)
    <div class="flex items-start gap-3 px-4 py-3 rounded-md bg-warning-container text-on-warning-container">
        <span class="material-symbols-outlined icon-fill text-[22px]">warning</span>
        <div>
            <p class="font-title text-title-sm">Pembayaran otomatis belum aktif</p>
            <p class="font-body text-body-sm">Donatur belum bisa berdonasi. Isi <span class="font-mono">MIDTRANS_SERVER_KEY</span> dan <span class="font-mono">MIDTRANS_CLIENT_KEY</span> di file <span class="font-mono">.env</span>, lalu jalankan <span class="font-mono">php artisan config:clear</span>.</p>
        </div>
    </div>
@endunless

@php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $ikonLog = [
        'Donasi'            => ['fact_check',   'bg-warning-container text-on-warning-container'],
        'Penyaluran'        => ['check_circle', 'bg-success-container text-on-success-container'],
        'Metode Pembayaran' => ['payments',     'bg-warning-container text-on-warning-container'],
        'Kampanye'          => ['campaign',     'bg-success-container text-on-success-container'],
        'Auth'              => ['login',        'bg-light-surface-container-high text-light-on-surface-variant'],
    ];
@endphp

<section aria-label="Ringkasan Metrik Utama" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <article class="card h-full p-6 flex flex-col justify-between gap-3">
        <header class="flex items-center justify-between gap-2">
            <h2 class="font-title text-title-sm text-light-on-surface-variant">Total Donasi</h2>
            <span class="material-symbols-outlined text-[20px] text-light-primary">volunteer_activism</span>
        </header>
        <div class="flex flex-col gap-1">
            <p class="font-headline text-headline-sm tabular-nums">{{ $rp($stat['terkumpul']) }}</p>
            @if($stat['pertumbuhan'] !== null)
                <p class="font-body text-body-sm {{ $stat['pertumbuhan'] >= 0 ? 'text-success' : 'text-light-error' }}">
                    {{ $stat['pertumbuhan'] >= 0 ? '+' : '' }}{{ number_format($stat['pertumbuhan'], 1, ',', '.') }}% dibanding bulan lalu
                </p>
            @else
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Bulan ini: {{ $rp($stat['bulanIni']) }}</p>
            @endif
        </div>
    </article>

    <article class="card h-full p-6 flex flex-col justify-between gap-3">
        <header class="flex items-center justify-between gap-2">
            <h2 class="font-title text-title-sm text-light-on-surface-variant">Menunggu Pembayaran</h2>
            <span class="material-symbols-outlined text-[20px] text-warning">pending_actions</span>
        </header>
        <div class="flex flex-col gap-1">
            <p class="font-headline text-headline-sm tabular-nums">{{ $stat['menungguJml'] }} Transaksi</p>
            <p class="font-body text-body-sm text-warning tabular-nums">
                {{ $stat['menungguJml'] ? 'Senilai '.$rp($stat['menungguNilai']).' belum dibayar' : 'Tidak ada pembayaran tertunda' }}
            </p>
        </div>
    </article>

    <article class="card h-full p-6 flex flex-col justify-between gap-3">
        <header class="flex items-center justify-between gap-2">
            <h2 class="font-title text-title-sm text-light-on-surface-variant">Dana Tersalurkan</h2>
            <span class="material-symbols-outlined text-[20px] text-light-primary">account_balance_wallet</span>
        </header>
        <div class="flex flex-col gap-1">
            <p class="font-headline text-headline-sm tabular-nums">{{ $rp($stat['tersalurkan']) }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ number_format($stat['rasio'], 1, ',', '.') }}% rasio penyaluran</p>
        </div>
    </article>

    <article class="card h-full p-6 flex flex-col justify-between gap-3">
        <header class="flex items-center justify-between gap-2">
            <h2 class="font-title text-title-sm text-light-on-surface-variant">Kampanye Aktif</h2>
            <span class="material-symbols-outlined text-[20px] text-light-primary">campaign</span>
        </header>
        <div class="flex flex-col gap-1">
            <p class="font-headline text-headline-sm tabular-nums">{{ $stat['aktif'] }} Program</p>
            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['mendekati'] }} program mendekati target</p>
        </div>
    </article>
</section>

<section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">
    <article class="xl:col-span-7 card p-6 flex flex-col justify-between gap-6">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-sm">Tren Donasi 7 Hari Terakhir</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Total masuk: <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $rp($tren['total']) }}</span></p>
            </div>
            @if($tren['namaPuncak'])<span class="badge badge-success">Puncak: {{ $tren['namaPuncak'] }}</span>@endif
        </header>
        <div class="grid grid-cols-7 gap-2 sm:gap-3 items-end h-52 pt-4">
            @foreach($tren['hari'] as $i => $hari)
                @php($puncak = $tren['puncak'] === $i)
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                    <span class="font-mono text-mono-sm tabular-nums {{ $puncak ? 'text-light-primary' : 'text-light-on-surface-variant' }}">
                        {{ $tren['nilai'][$i] >= 1000000 ? round($tren['nilai'][$i] / 1000000, 1).'jt' : ($tren['nilai'][$i] >= 1000 ? round($tren['nilai'][$i] / 1000).'rb' : (int) $tren['nilai'][$i]) }}
                    </span>
                    <div class="w-full max-w-[44px] rounded-t {{ $puncak ? 'bg-light-primary' : 'bg-light-surface-container-highest' }}" style="height: {{ $tren['persen'][$i] }}%"></div>
                    <span class="font-label text-label-md {{ $puncak ? 'text-light-primary' : 'text-light-on-surface-variant' }}">{{ $hari }}</span>
                </div>
            @endforeach
        </div>
    </article>

    <article class="xl:col-span-5 card p-6 flex flex-col justify-between gap-5">
        <header class="flex items-center justify-between gap-2">
            <h2 class="font-headline text-headline-sm">Log Aktivitas Terbaru</h2>
            <a href="{{ route('admin.log.index') }}" class="font-label text-label-md text-light-primary hover:underline">Lihat Semua</a>
        </header>
        <ul class="flex flex-col divide-y divide-light-outline-variant">
            @forelse($log as $l)
                @php($ik = $ikonLog[$l->modul] ?? ['history', 'bg-light-surface-container-high text-light-on-surface-variant'])
                <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3">
                    <span class="w-8 h-8 rounded-full {{ $ik[1] }} flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]">{{ $ik[0] }}</span>
                    </span>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <p class="font-body text-body-md text-light-on-surface">{{ $l->aktivitas }}@if($l->keterangan) <span class="text-light-on-surface-variant">· {{ \Illuminate\Support\Str::limit($l->keterangan, 70) }}</span>@endif</p>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Oleh {{ $l->pengguna->nama }} • {{ $l->waktu->diffForHumans() }}</span>
                    </div>
                </li>
            @empty
                <li class="py-3 text-light-on-surface-variant font-body text-body-md">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </article>
</section>

<section aria-label="Donasi Terbaru" class="flex flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-col gap-0.5">
            <h2 class="font-headline text-headline-sm">Donasi Terbaru</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Pembayaran masuk otomatis lewat Midtrans, tanpa verifikasi manual</p>
        </div>
        <a href="{{ route('admin.donasi.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>

    <div class="w-full overflow-x-auto card">
        <table class="w-full text-left border-collapse min-w-[720px]">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                    <th scope="col" class="th">ID &amp; Donatur</th>
                    <th scope="col" class="th">Kampanye</th>
                    <th scope="col" class="th">Metode</th>
                    <th scope="col" class="th text-right">Nominal</th>
                    <th scope="col" class="th">Status</th>
                    <th scope="col" class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse($antrean as $d)
                    <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <td class="px-5 py-4">
                            <div class="flex flex-col">
                                <span class="font-title text-title-sm text-light-on-surface">{{ $d->donatur->nama }}</span>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $d->kode }}</span>
                            </div>
                        </td>
                        <td class="td">{{ \Illuminate\Support\Str::limit($d->kampanye->judul, 36) }}</td>
                        <td class="td">{{ $d->metode_pembayaran }}</td>
                        <td class="px-5 py-4 text-right"><span class="money">@rupiah($d->nominal)</span></td>
                        <td class="px-5 py-4"><x-status :s="$d->status_verifikasi" /></td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.donasi.index', ['lihat' => $d->id]) }}" class="btn btn-outline btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center font-body text-body-md text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-[40px] text-light-primary block mx-auto mb-1">inbox</span>
                        Belum ada donasi masuk.
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
