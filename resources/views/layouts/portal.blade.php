<!doctype html>
<html lang="id">
<head>
    <title>@yield('title', 'Beranda') — Yayasan Berbagi</title>
    @include('layouts._tema')
    @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
@php
    $u = auth()->user();
    $navDonatur = [
        ['beranda',               'home',               'Beranda',      'beranda'],
        ['portal.kampanye.index', 'volunteer_activism', 'Kampanye',     'portal.kampanye.*'],
        ['portal.cara',           'help',               'Cara Donasi',  'portal.cara'],
        ['donatur.dashboard',     'receipt_long',       'Donasi Saya',  'donatur.dashboard'],
    ];
@endphp

<div class="min-h-screen flex flex-col">
    {{-- ===== Header ===== --}}
    <header class="sticky top-0 z-30 bg-light-surface/95 backdrop-blur border-b border-light-outline-variant">
        <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 min-w-0">
                <span class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined icon-fill text-[22px]">volunteer_activism</span>
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-body text-body-sm text-light-on-surface-variant leading-tight">Yayasan Berbagi</span>
                    <span class="font-headline text-title-md text-light-on-surface truncate leading-tight">
                        @auth Halo, {{ \Illuminate\Support\Str::words($u->nama, 1, '') }} @else Berbagi Kebaikan @endauth
                    </span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1">
                @foreach($navDonatur as [$rute, $ikon, $label, $pola])
                    <a href="{{ route($rute) }}" class="px-3.5 py-2 rounded font-label text-label-lg transition-colors duration-state-change
                        {{ request()->routeIs($pola) ? 'bg-light-surface-container text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Daftar</a>
                @else
                    <details class="relative">
                        <summary class="list-none cursor-pointer [&::-webkit-details-marker]:hidden w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center font-title text-title-md">
                            {{ mb_strtoupper(mb_substr($u->nama, 0, 1)) }}
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 card p-2 z-40 shadow-lg flex flex-col">
                            <div class="px-3 py-2 border-b border-light-outline-variant mb-1">
                                <p class="font-title text-title-sm truncate">{{ $u->nama }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $u->email }}</p>
                            </div>
                            @if($u->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-light-surface-container-low font-label text-label-lg">
                                    <span class="material-symbols-outlined text-[18px]">dashboard</span> Panel Admin</a>
                            @else
                                <a href="{{ route('donatur.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-light-surface-container-low font-label text-label-lg">
                                    <span class="material-symbols-outlined text-[18px]">receipt_long</span> Donasi Saya</a>
                                <a href="{{ route('donatur.donasi.create') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-light-surface-container-low font-label text-label-lg">
                                    <span class="material-symbols-outlined text-[18px]">favorite</span> Berdonasi</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="w-full flex items-center gap-2 px-3 py-2 rounded hover:bg-light-error-container text-light-error font-label text-label-lg">
                                    <span class="material-symbols-outlined text-[18px]">logout</span> Keluar</button>
                            </form>
                        </div>
                    </details>
                @endguest
            </div>
        </div>
    </header>

    {{-- ===== Konten ===== --}}
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-5 md:py-8 pb-28 md:pb-12 flex flex-col gap-6 md:gap-10">
        @if(session('success'))
            <div class="flex items-start gap-3 px-4 py-3 rounded-md bg-success-container text-on-success-container">
                <span class="material-symbols-outlined icon-fill text-[20px]">check_circle</span>
                <p class="font-body text-body-md">{{ session('success') }}</p>
            </div>
        @endif
        @if($errors->any())
            <div class="flex items-start gap-3 px-4 py-3 rounded-md bg-light-error-container text-light-on-error-container">
                <span class="material-symbols-outlined icon-fill text-[20px]">error</span>
                <ul class="font-body text-body-md list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ===== Footer (layar lebar) ===== --}}
    <footer class="hidden md:block border-t border-light-outline-variant bg-light-surface-container-low">
        <div class="max-w-6xl mx-auto px-6 py-8 flex items-center justify-between gap-6">
            <div class="flex flex-col gap-1">
                <span class="font-headline text-title-md">Yayasan Berbagi</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Donasi transparan: setiap rupiah terkumpul dan tersalurkan dapat dipantau.</span>
            </div>
            <span class="font-body text-body-sm text-light-on-surface-variant">&copy; {{ date('Y') }} Yayasan Berbagi</span>
        </div>
    </footer>

    {{-- ===== Navigasi bawah (HP) ===== --}}
    <nav aria-label="Navigasi Donatur" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface-container-lowest border-t border-light-outline-variant px-2 py-2">
        <div class="grid grid-cols-4 gap-1">
            @foreach($navDonatur as [$rute, $ikon, $label, $pola])
                @php($aktif = request()->routeIs($pola))
                <a href="{{ route($rute) }}" class="flex flex-col items-center justify-center gap-1 py-1.5 rounded {{ $aktif ? 'text-light-primary' : 'text-light-on-surface-variant' }}">
                    <span class="material-symbols-outlined text-[22px] {{ $aktif ? 'icon-fill' : '' }}">{{ $ikon }}</span>
                    <span class="font-label text-label-md">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </nav>
</div>

<script>
    window.rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(n) || 0));
    window.esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
</script>
@stack('scripts')
</body>
</html>
