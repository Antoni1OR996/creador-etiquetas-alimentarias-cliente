@if ($paginator->hasPages())
<nav role="navigation" aria-label="Paginació" class="flex flex-wrap items-center justify-center gap-2">
    @if ($paginator->onFirstPage())
    <span class="rounded-full border border-ink/10 px-5 py-2 text-ink/30">Anterior</span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-full border border-ink/10 px-5 py-2 text-ink transition hover:border-brand hover:text-brand">Anterior</a>
    @endif

    @foreach ($elements as $element)
    @if (is_string($element))
    <span class="px-2 text-ink/40">{{ $element }}</span>
    @endif

    @if (is_array($element))
    @foreach ($element as $page => $url)
    @if ($page == $paginator->currentPage())
    <span aria-current="page" class="rounded-full bg-brand px-4 py-2 font-semibold text-white">{{ $page }}</span>
    @else
    <a href="{{ $url }}" aria-label="Ves a la pàgina {{ $page }}" class="rounded-full px-4 py-2 text-ink transition hover:bg-ink/5">{{ $page }}</a>
    @endif
    @endforeach
    @endif
    @endforeach

    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-full border border-ink/10 px-5 py-2 text-ink transition hover:border-brand hover:text-brand">Següent</a>
    @else
    <span class="rounded-full border border-ink/10 px-5 py-2 text-ink/30">Següent</span>
    @endif
</nav>
@endif