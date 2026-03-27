@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-meta">
            Mostrando pagina {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
        </div>
        <div class="pagination-controls">
            <a
                href="{{ $paginator->previousPageUrl() ?: '#' }}"
                class="pagination-btn {{ $paginator->onFirstPage() ? 'is-disabled' : '' }}"
                aria-disabled="{{ $paginator->onFirstPage() ? 'true' : 'false' }}"
            >Anterior</a>
            <span class="pagination-page">{{ $paginator->currentPage() }}/{{ $paginator->lastPage() }}</span>
            <a
                href="{{ $paginator->nextPageUrl() ?: '#' }}"
                class="pagination-btn {{ $paginator->hasMorePages() ? '' : 'is-disabled' }}"
                aria-disabled="{{ $paginator->hasMorePages() ? 'false' : 'true' }}"
            >Siguiente</a>
        </div>
    </div>
@endif
