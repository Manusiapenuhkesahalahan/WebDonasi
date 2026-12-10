@php
    $menu = [
        ['admin.dashboard',               'dashboard',              'Dashboard',         'admin.dashboard'],
        ['admin.kampanye.index',          'campaign',               'Kampanye',          'admin.kampanye.*'],
        ['admin.donasi.index',            'fact_check',             'Donasi Masuk',      'admin.donasi.*'],
        ['admin.penyaluran.index',        'account_balance_wallet', 'Penyaluran Dana',   'admin.penyaluran.*'],
        ['admin.log.index',               'history',                'Log Aktivitas',     'admin.log.*'],
    ];
    $menunggu = \App\Models\Donasi::perluDiperiksa()->count();
@endphp

<div class="flex flex-col gap-8">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-2">
        <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined icon-fill text-[22px]">volunteer_activism</span>
        </div>
        <div class="flex flex-col">
            <span class="font-headline text-title-md text-light-on-surface">Yayasan Berbagi</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Panel Admin</span>
        </div>
    </a>

    <nav aria-label="Navigasi Admin" class="flex flex-col gap-1.5">
        @foreach($menu as [$rute, $ikon, $label, $pola])
            @php($aktif = request()->routeIs($pola))
            <a href="{{ route($rute) }}"
               class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded transition-colors duration-state-change
                      {{ $aktif ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface' }}">
                <span class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[20px] {{ $aktif ? 'icon-fill' : '' }}">{{ $ikon }}</span>
                    <span class="font-label text-label-lg">{{ $label }}</span>
                </span>
                @if($rute === 'admin.donasi.index' && $menunggu > 0)
                    <span role="status" class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                        <span class="font-label text-label-md">{{ $menunggu }}</span>
                    </span>
                @endif
            </a>
        @endforeach
    </nav>
</div>

<div class="flex flex-col gap-4 pt-5 border-t border-light-outline-variant">
    <a href="{{ route('beranda') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-light-on-surface-variant hover:bg-light-surface-container">
        <span class="material-symbols-outlined text-[20px]">open_in_new</span>
        <span class="font-label text-label-lg">Lihat Situs Donatur</span>
    </a>
    <div class="flex items-center gap-3 px-2">
        <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center font-title text-title-md shrink-0">
            {{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
        </div>
        <div class="flex flex-col min-w-0 flex-1">
            <span class="font-title text-title-sm text-light-on-surface truncate">{{ auth()->user()->nama }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant truncate">Admin Yayasan</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="inline-flex items-center justify-center w-9 h-9 rounded text-light-on-surface-variant hover:bg-light-surface-container" title="Keluar" aria-label="Keluar">
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </button>
        </form>
    </div>
</div>
