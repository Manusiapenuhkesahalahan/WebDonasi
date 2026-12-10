@if ($paginator->hasPages())
<nav role="navigation" aria-label="Paginasi" class="flex flex-wrap items-center justify-between gap-3">
    <p class="font-body text-body-sm text-light-on-surface-variant">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
    </p>
    <div class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <span class="btn btn-outline btn-sm opacity-50 pointer-events-none"><span class="material-symbols-outlined text-[18px]">chevron_left</span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline btn-sm" aria-label="Sebelumnya"><span class="material-symbols-outlined text-[18px]">chevron_left</span></a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-light-on-surface-variant">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="btn btn-primary btn-sm min-w-9">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="btn btn-outline btn-sm min-w-9">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline btn-sm" aria-label="Berikutnya"><span class="material-symbols-outlined text-[18px]">chevron_right</span></a>
        @else
            <span class="btn btn-outline btn-sm opacity-50 pointer-events-none"><span class="material-symbols-outlined text-[18px]">chevron_right</span></span>
        @endif
    </div>
</nav>
@endif
