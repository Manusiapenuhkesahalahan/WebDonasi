<!doctype html>
<html lang="id">
<head>
    <title>@yield('title', 'Dashboard') — Yayasan Berbagi</title>
    @include('layouts._tema')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
<div class="min-h-screen flex">

    {{-- Sidebar (tetap di desktop, geser di HP) --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-[260px] -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:shrink-0
               transition-transform duration-surface-enter flex flex-col justify-between overflow-y-auto
               bg-light-surface-container-low border-r border-light-outline-variant p-5">
        @include('admin._sidebar')
    </aside>
    <div id="scrim" class="fixed inset-0 z-30 bg-black/40 hidden lg:hidden"></div>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-20 bg-light-surface border-b border-light-outline-variant px-4 sm:px-6 py-4 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <button id="menu-btn" type="button" aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 shrink-0 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
                <div class="flex flex-col min-w-0">
                    <h1 class="font-headline text-title-lg sm:text-headline-md text-light-on-surface truncate">@yield('title', 'Dashboard')</h1>
                    <p class="hidden sm:block font-body text-body-sm text-light-on-surface-variant">@yield('subtitle')</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden md:inline-flex items-center gap-2 px-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                    <span class="font-label text-label-md">{{ now()->translatedFormat('F Y') }}</span>
                </div>
                @php($perluCek = \App\Models\Donasi::perluDiperiksa()->count())
                <a href="{{ route('admin.donasi.index') }}" aria-label="Donasi menunggu verifikasi"
                   class="relative inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest text-light-on-surface-variant border border-light-outline-variant hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                    @if($perluCek > 0)<span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-light-secondary"></span>@endif
                </a>
                <a href="{{ route('admin.kampanye.create') }}" class="btn btn-primary hidden sm:inline-flex">
                    <span class="material-symbols-outlined text-[18px]">add</span> Buat Kampanye
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-8 max-w-[1440px] w-full mx-auto">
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
    </div>
</div>

<script>
    window.rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(n) || 0));
    const sb = document.getElementById('sidebar'), sc = document.getElementById('scrim');
    function bukaMenu(buka) { sb.classList.toggle('-translate-x-full', !buka); sc.classList.toggle('hidden', !buka); }
    document.getElementById('menu-btn').addEventListener('click', () => bukaMenu(true));
    sc.addEventListener('click', () => bukaMenu(false));
</script>
@stack('scripts')
</body>
</html>
