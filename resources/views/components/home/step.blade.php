@props([
    'number',
    'title',
    'description',
    'image',
    'imageAlt',
    'imageWidth',
    'imageHeight',
    'last' => false,
])

<li {{ $attributes->merge(['class' => 'relative flex']) }}>
    <article class="flex h-full flex-1 flex-col rounded-lg border border-line bg-surface p-5 sm:p-6">
        <div class="flex items-baseline gap-2">
            <span class="text-xl font-bold tabular-nums text-brand" aria-hidden="true">{{ $number }}.</span>
            <h3 class="text-xl font-bold text-ink">{{ $title }}</h3>
        </div>

        <figure class="mt-4">
            <img
                src="{{ asset($image) }}"
                alt="{{ $imageAlt }}"
                width="{{ $imageWidth }}"
                height="{{ $imageHeight }}"
                loading="lazy"
                decoding="async"
                class="mx-auto aspect-square h-auto w-full max-w-56 rounded-lg object-contain"
            >
        </figure>

        <p class="mt-4 max-w-prose text-base leading-relaxed text-ink-muted">{{ $description }}</p>
    </article>

    @unless ($last)
        <span
            aria-hidden="true"
            class="pointer-events-none absolute left-1/2 top-full flex size-10 -translate-x-1/2 items-center justify-center text-brand md:left-full md:top-1/2 md:translate-x-0 md:-translate-y-1/2"
        >
            <x-heroicon-o-arrow-down class="size-6 md:hidden" />
            <x-heroicon-o-arrow-right class="hidden size-6 md:block" />
        </span>
    @endunless
</li>
