@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginasi" class="mt-6">
        <ul class="flex flex-wrap items-center justify-center gap-2">
            @if ($paginator->onFirstPage())
                <li aria-disabled="true">
                    <span class="inline-flex min-h-11 items-center rounded-lg border border-line bg-surface-sunken px-3 text-ink-muted">Sebelumnya</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-11 items-center rounded-lg border border-line-strong bg-surface px-3 font-bold text-brand hover:bg-brand-soft">Sebelumnya</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li aria-disabled="true"><span class="inline-flex min-h-11 items-center px-2 text-ink-muted">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page"><span class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg bg-brand px-3 font-bold text-on-brand">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-line-strong bg-surface px-3 font-bold text-brand hover:bg-brand-soft">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-11 items-center rounded-lg border border-line-strong bg-surface px-3 font-bold text-brand hover:bg-brand-soft">Berikutnya</a>
                </li>
            @else
                <li aria-disabled="true">
                    <span class="inline-flex min-h-11 items-center rounded-lg border border-line bg-surface-sunken px-3 text-ink-muted">Berikutnya</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
