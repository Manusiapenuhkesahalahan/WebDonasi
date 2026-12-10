@extends('layouts.portal')
@section('title', 'Beranda')

@section('content')
{{-- Hero --}}
<section aria-label="Transparansi Donasi" class="flex flex-col gap-4">
    <div class="bg-light-primary text-light-on-primary rounded-md p-5 sm:p-8 lg:p-12 flex flex-col gap-5 relative overflow-hidden">
        <span class="material-symbols-outlined icon-fill absolute -right-4 -bottom-6 text-[200px] md:text-[280px] opacity-10 select-none">volunteer_activism</span>
        <div class="flex flex-col gap-3 max-w-2xl relative">
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-balance">Berbagi kebaikan, terpantau secara transparan.</h1>
            <p class="font-body text-body-md md:text-body-lg opacity-95 text-pretty">Salurkan donasi Anda dan lihat sendiri berapa dana yang terkumpul, sudah disalurkan ke siapa, dan berapa sisanya. Semua tercatat jelas, lengkap dengan bukti.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 relative">
            <a href="{{ route('portal.kampanye.index') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined icon-fill text-[18px]">favorite</span><span class="font-label text-label-lg">Mulai Berdonasi</span>
            </a>
            <a href="{{ route('portal.cara') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded border border-light-on-primary text-light-on-primary hover:bg-white/10">
                <span class="font-label text-label-lg">Cara Berdonasi</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 items-stretch">
        @foreach([
            ['st-terkumpul',   'Dana terkumpul',    'wallet',               'bg-success-container text-on-success-container', 'Rp '.number_format($stat['terkumpul'], 0, ',', '.')],
            ['st-tersalurkan', 'Sudah disalurkan',  'volunteer_activism',   'bg-warning-container text-on-warning-container', 'Rp '.number_format($stat['tersalurkan'], 0, ',', '.')],
            ['st-donatur',     'Donatur berpartisipasi', 'groups',          'bg-light-surface-container-high text-light-primary', number_format($stat['donatur'], 0, ',', '.')],
            ['st-kampanye',    'Kampanye aktif',    'campaign',             'bg-light-surface-container-high text-light-primary', $stat['kampanye']],
        ] as [$id, $label, $ikon, $warna, $nilai])
            <article class="card h-full p-3.5 sm:p-5 flex flex-col justify-between gap-2.5">
                <span class="w-8 h-8 sm:w-10 sm:h-10 rounded {{ $warna }} flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">{{ $ikon }}</span>
                </span>
                <div class="flex flex-col">
                    <span id="{{ $id }}" class="font-headline text-title-md sm:text-headline-sm tabular-nums">{{ $nilai }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $label }}</span>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Kampanye --}}
<section aria-label="Kampanye" class="flex flex-col gap-4">
    <div class="flex items-end justify-between gap-3">
        <div class="flex flex-col gap-0.5">
            <h2 class="font-headline text-headline-sm md:text-headline-md">Kampanye Terbaru</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Pilih program yang ingin Anda dukung. Dana terkumpul diperbarui otomatis.</p>
        </div>
        <a href="{{ route('portal.kampanye.index') }}" class="font-label text-label-lg text-light-primary hover:underline whitespace-nowrap">Lihat semua</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @forelse($kampanye as $k)
            @include('portal._kartu', ['k' => $k])
        @empty
            <div class="md:col-span-2 lg:col-span-3 card p-10 text-center text-light-on-surface-variant">
                <span class="material-symbols-outlined text-[44px] text-light-primary">inbox</span>
                <p class="font-body text-body-md mt-2">Belum ada kampanye aktif. Silakan kembali lagi nanti.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- Cara singkat --}}
<section aria-label="Cara Donasi Singkat" class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-4 sm:p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between gap-2">
        <h2 class="font-title text-title-md sm:text-headline-sm">Cara Berdonasi</h2>
        <a href="{{ route('portal.cara') }}" class="font-label text-label-md text-light-primary hover:underline">Panduan Lengkap</a>
    </div>
    <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
        @foreach([['search', 'Pilih Program', 'Telusuri kampanye yang sesuai.'], ['qr_code_2', 'Bayar QRIS/VA', 'Pilih QRIS, VA, atau e-wallet.'], ['verified', 'Pantau Dampak', 'Lihat laporan penyaluran dan bukti.']] as [$ikon, $judul, $isi])
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-3 sm:p-4 flex flex-col gap-1.5">
                <span class="material-symbols-outlined text-[20px] sm:text-[24px] text-light-primary">{{ $ikon }}</span>
                <span class="font-label text-label-md sm:text-label-lg text-light-on-surface">{{ $judul }}</span>
                <span class="hidden sm:block font-body text-body-sm text-light-on-surface-variant">{{ $isi }}</span>
            </div>
        @endforeach
    </div>
</section>

@guest
<section class="card p-6 sm:p-8 text-center flex flex-col items-center gap-3">
    <h2 class="font-headline text-headline-sm">Siap berbagi kebaikan?</h2>
    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Buat akun gratis untuk berdonasi dan memantau riwayat donasi Anda.</p>
    <div class="flex flex-wrap justify-center gap-2.5">
        <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-outline">Saya sudah punya akun</a>
    </div>
</section>
@endguest
@endsection

@push('scripts')
@include('portal._poll_kartu')
<script>
    async function segarkanStatistik() {
        try {
            const r = await fetch('{{ url('/api/statistik') }}', { headers: { Accept: 'application/json' } });
            const d = await r.json();
            document.getElementById('st-terkumpul').textContent = rupiah(d.total_terkumpul);
            document.getElementById('st-tersalurkan').textContent = rupiah(d.total_tersalurkan);
            document.getElementById('st-donatur').textContent = new Intl.NumberFormat('id-ID').format(d.jumlah_donatur);
            document.getElementById('st-kampanye').textContent = d.kampanye_aktif;
        } catch (e) {}
    }
    setInterval(segarkanStatistik, 8000);
</script>
@endpush
