@if ($paginator->hasPages())
    @php($paginationBase = request()->getBaseUrl().request()->getPathInfo())
    <nav class="pagination-nav" role="navigation" aria-label="Paginação de resultados">
        <p class="pagination-summary">
            A mostrar <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
            de <strong>{{ $paginator->total() }}</strong> resultados
        </p>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="pagination-control is-disabled" aria-disabled="true">← Anterior</span>
            @else
                @php($previousQuery = request()->query())
                @php($previousQuery[$paginator->getPageName()] = $paginator->currentPage() - 1)
                <a class="pagination-control" href="{{ $paginationBase.'?'.http_build_query($previousQuery) }}" rel="prev">← Anterior</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @php($pageQuery = request()->query())
                        @php($pageQuery[$paginator->getPageName()] = $page)
                        @php($pageHref = $paginationBase.'?'.http_build_query($pageQuery))
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-page is-current" aria-current="page" aria-label="Página {{ $page }}">{{ $page }}</span>
                        @else
                            <a class="pagination-page" href="{{ $pageHref }}" aria-label="Ir para a página {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                @php($nextQuery = request()->query())
                @php($nextQuery[$paginator->getPageName()] = $paginator->currentPage() + 1)
                <a class="pagination-control" href="{{ $paginationBase.'?'.http_build_query($nextQuery) }}" rel="next">Seguinte →</a>
            @else
                <span class="pagination-control is-disabled" aria-disabled="true">Seguinte →</span>
            @endif
        </div>
    </nav>
@endif
