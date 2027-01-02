@props([
    'icon',
    'title',
    'description',
    'points' => [],
])

<article class="flex h-full flex-col">
    <span class="inline-flex shrink-0 items-center text-brand" aria-hidden="true">
        <x-dynamic-component :component="'heroicon-o-'.$icon" class="size-7" />
    </span>

    <h3 class="mt-4 text-xl font-bold text-ink">{{ $title }}</h3>
    <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-muted">{{ $description }}</p>

    @if (count($points) > 0)
        <ul class="mt-4 flex-1 space-y-3">
            @foreach ($points as $point)
                <li class="flex items-start gap-2 text-sm leading-relaxed text-ink">
                    <x-heroicon-o-check class="mt-0.5 size-4 shrink-0 text-brand" aria-hidden="true" />
                    <span>{{ $point }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</article>
