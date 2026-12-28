@if ($paginator->hasPages())
    <nav class="modern-pagination" role="navigation" aria-label="Sayfalama">
        @if ($paginator->onFirstPage())
            <span class="page-arrow disabled" aria-hidden="true">‹</span>
        @else
            <a class="page-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Önceki sayfa">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-ellipsis">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-number active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-number" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Sonraki sayfa">›</a>
        @else
            <span class="page-arrow disabled" aria-hidden="true">›</span>
        @endif
    </nav>
@endif
