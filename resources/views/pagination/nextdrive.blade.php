@if ($paginator->hasPages())
    <nav class="pagination-nav" role="navigation" aria-label="Paginação de resultados">
        <p class="pagination-summary">
            A mostrar <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
            de <strong>{{ $paginator->total() }}</strong> resultados
        </p>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="pagination-control is-disabled" aria-disabled="true">← Anterior</span>
            @else
                <a class="pagination-control" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Anterior</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-page is-current" aria-current="page" aria-label="Página {{ $page }}">{{ $page }}</span>
                        @else
                            <a class="pagination-page" href="{{ $url }}" aria-label="Ir para a página {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="pagination-control" href="{{ $paginator->nextPageUrl() }}" rel="next">Seguinte →</a>
            @else
                <span class="pagination-control is-disabled" aria-disabled="true">Seguinte →</span>
            @endif
        </div>
    </nav>
@endif
