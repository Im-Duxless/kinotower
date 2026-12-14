@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Страницы">
        @if (!$paginator->onFirstPage())
            <a rel="prev" href="{{ $paginator->previousPageUrl() }}">← Назад</a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Страница {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a rel="next" href="{{ $paginator->nextPageUrl() }}">Далее →</a>
        @endif
    </nav>
@endif
