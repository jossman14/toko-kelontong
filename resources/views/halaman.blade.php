@if ($paginator->hasPages())
<nav class="halaman" aria-label="Halaman">
    @if ($paginator->onFirstPage())<span></span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endif
    <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>@else<span></span>@endif
</nav>
@endif
