@if ($paginator->hasPages())
    <nav class="{{ $navClass }}" aria-label="Product pages" data-ajax-pagination>
        @if ($paginator->onFirstPage())
            <span class="{{ $pageClass }}" aria-disabled="true" aria-label="Previous page"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></span>
        @else
            <a class="{{ $pageClass }}" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></a>
        @endif

        @php
            $visiblePages = collect([1, $paginator->lastPage()])
                ->merge(range(max(1, $paginator->currentPage() - 1), min($paginator->lastPage(), $paginator->currentPage() + 1)))
                ->unique()
                ->sort()
                ->values();
            $previousPage = null;
        @endphp

        @foreach ($visiblePages as $page)
            @if ($previousPage !== null && $page > $previousPage + 1)
                <span class="{{ $ellipsisClass }}" aria-hidden="true">&hellip;</span>
            @endif
            @if ($page === $paginator->currentPage())
                <span class="{{ $pageClass }}" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
            @else
                <a class="{{ $pageClass }}" href="{{ $paginator->url($page) }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
            @endif
            @php($previousPage = $page)
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="{{ $pageClass }}" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></a>
        @else
            <span class="{{ $pageClass }}" aria-disabled="true" aria-label="Next page"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></span>
        @endif
    </nav>
@endif
