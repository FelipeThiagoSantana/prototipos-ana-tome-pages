@if ($paginator->hasPages())
<nav class="filtros" style="justify-content:center" aria-label="Paginação">
    @if ($paginator->onFirstPage())
        <button type="button" disabled>‹ Anterior</button>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"><button type="button">‹ Anterior</button></a>
    @endif
    @foreach (range(1, $paginator->lastPage()) as $page)
        <a href="{{ $paginator->url($page) }}"><button type="button" @class(['on' => $page === $paginator->currentPage()])>{{ $page }}</button></a>
    @endforeach
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"><button type="button">Próxima ›</button></a>
    @else
        <button type="button" disabled>Próxima ›</button>
    @endif
</nav>
@endif
