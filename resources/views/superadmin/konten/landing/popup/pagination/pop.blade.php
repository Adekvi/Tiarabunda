@if ($paginator->hasPages())
    <nav class="pop-pagination" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="pop-page-btn is-disabled" aria-disabled="true">&lsaquo;</span>
        @else
            <a class="pop-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pop-page-btn is-disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pop-page-btn is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pop-page-btn" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pop-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">&rsaquo;</a>
        @else
            <span class="pop-page-btn is-disabled" aria-disabled="true">&rsaquo;</span>
        @endif
    </nav>
@endif
