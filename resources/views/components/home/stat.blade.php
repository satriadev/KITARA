@props([
    'value',
    'description',
    'sourceLabel',
    'sourceUrl' => null,
])

<article class="flex h-full flex-col rounded-lg bg-surface p-6 text-ink shadow-sm">
    <p class="text-4xl font-bold leading-none tracking-tight tabular-nums text-brand sm:text-5xl">
        {{ $value }}
    </p>

    <p class="mt-4 max-w-prose flex-1 text-base leading-relaxed text-ink">
        {{ $description }}
    </p>

    <p class="mt-5 text-sm leading-relaxed text-ink-muted">
        @if ($sourceUrl)
            <a
                href="{{ $sourceUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-start gap-1 text-brand underline decoration-line-strong underline-offset-4 transition-colors hover:text-brand-hover hover:decoration-brand-hover"
            >
                <span>{{ $sourceLabel }}</span>
                <x-heroicon-o-arrow-up-right class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
            </a>
        @else
            {{ $sourceLabel }}
        @endif
    </p>
</article>
