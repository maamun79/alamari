@if ($paginator->hasPages())
<nav class="pager" aria-label="Pages">
  @if ($paginator->onFirstPage())<span class="b b--s is-off">← Newer</span>@else<a class="b b--s" href="{{ $paginator->previousPageUrl() }}">← Newer</a>@endif
  <span class="muted">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages())<a class="b b--s" href="{{ $paginator->nextPageUrl() }}">Older →</a>@else<span class="b b--s is-off">Older →</span>@endif
</nav>
@endif
