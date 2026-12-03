@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Постраничная навигация">
        @if ($paginator->onFirstPage())
            <span class="is-disabled" aria-hidden="true">←</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Назад">←</a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="is-active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Вперёд">→</a>
        @else
            <span class="is-disabled" aria-hidden="true">→</span>
        @endif
    </nav>
@endif
