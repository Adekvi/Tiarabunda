@if ($paginator->hasPages())
    <nav class="faq-pagination" role="navigation" aria-label="Navigasi Halaman FAQ">
        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="faq-page is-disabled" aria-disabled="true" aria-label="Sebelumnya">
                ‹
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="faq-page" aria-label="Sebelumnya">
                ‹
            </a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="faq-page is-dots" aria-disabled="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="faq-page is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="faq-page">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="faq-page" aria-label="Berikutnya">
                ›
            </a>
        @else
            <span class="faq-page is-disabled" aria-disabled="true" aria-label="Berikutnya">
                ›
            </span>
        @endif
    </nav>
@endif
