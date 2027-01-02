@props([
    'id',
    'heading',
    'intro' => null,
    'variant' => 'surface',
])

<section
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-heading"
    @if ($variant === 'brand') data-surface="brand" @endif
    {{ $attributes->merge(['class' => match ($variant) {
        'alt' => 'bg-surface-alt',
        'brand' => 'bg-brand text-on-brand',
        default => 'bg-surface',
    }]) }}
>
    <div class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 md:py-16">
        <h2 id="{{ $id }}-heading" class="text-2xl font-bold {{ $variant === 'brand' ? 'text-on-brand' : 'text-ink' }}">
            {{ $heading }}
        </h2>

        @if ($intro)
            <p class="mt-3 max-w-prose text-base leading-relaxed {{ $variant === 'brand' ? 'text-on-brand' : 'text-ink-muted' }}">
                {{ $intro }}
            </p>
        @endif

        {{ $slot }}
    </div>
</section>
