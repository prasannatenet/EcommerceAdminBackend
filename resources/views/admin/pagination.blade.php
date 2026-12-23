@php
    $paginator->appends(request()->except($paginator->getPageName()));
    $pageName = $paginator->getPageName();
    $lastPage = $paginator->lastPage();
    $perPageOptions = collect([10, 25, 50, 100, $paginator->perPage()])->unique()->sort()->values();
@endphp

<nav class="admin-pagination" role="navigation" aria-label="Pagination Navigation">
    <div class="admin-pagination__settings">
        <label for="admin-page-{{ $pageName }}">Page</label>
        <input id="admin-page-{{ $pageName }}" class="admin-pagination__page-input" type="number" min="1" max="{{ $lastPage }}" value="{{ $paginator->currentPage() }}" inputmode="numeric" aria-label="Page number" required data-admin-page-input data-page-name="{{ $pageName }}">
        <span>of {{ $lastPage }}</span>
        <span class="admin-pagination__divider" aria-hidden="true"></span>
        <label for="admin-per-page-{{ $pageName }}">Rows per page</label>
        <select id="admin-per-page-{{ $pageName }}" class="admin-pagination__select" aria-label="Rows per page" data-admin-per-page>
            @foreach ($perPageOptions as $option)
                <option value="{{ $option }}" @selected($option === $paginator->perPage())>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <div class="admin-pagination__links">
        @if ($paginator->onFirstPage())
            <span class="admin-pagination__button is-disabled" aria-label="First page" aria-disabled="true">&laquo;</span>
            <span class="admin-pagination__button is-disabled" aria-label="Previous page" aria-disabled="true">&lsaquo;</span>
        @else
            <a class="admin-pagination__button" href="{{ $paginator->url(1) }}" aria-label="First page">&laquo;</a>
            <a class="admin-pagination__button" href="{{ $paginator->previousPageUrl() }}" aria-label="Previous page">&lsaquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="admin-pagination__ellipsis" aria-hidden="true">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="admin-pagination__number is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="admin-pagination__number" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->onLastPage())
            <span class="admin-pagination__button is-disabled" aria-label="Next page" aria-disabled="true">&rsaquo;</span>
            <span class="admin-pagination__button is-disabled" aria-label="Last page" aria-disabled="true">&raquo;</span>
        @else
            <a class="admin-pagination__button" href="{{ $paginator->nextPageUrl() }}" aria-label="Next page">&rsaquo;</a>
            <a class="admin-pagination__button" href="{{ $paginator->url($lastPage) }}" aria-label="Last page">&raquo;</a>
        @endif
    </div>
</nav>

@once
    <script src="{{ asset('js/admin-pagination.js') }}" defer></script>
@endonce
