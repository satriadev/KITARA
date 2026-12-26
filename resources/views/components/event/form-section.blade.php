@props([
    'number',
    'title',
    'description' => null,
    'first' => false,
])

<section
    aria-labelledby="event-section-{{ $number }}"
    @class(['mt-8 border-t border-line pt-8' => ! $first])
>
    <div class="mb-5 flex gap-3">
        <span class="mt-0.5 text-sm font-bold tabular-nums text-brand" aria-hidden="true">{{ $number }}</span>
        <div class="space-y-1">
            <h2 id="event-section-{{ $number }}" class="text-lg font-bold text-ink">{{ $title }}</h2>
            @if ($description)
                <p class="text-sm leading-relaxed text-ink-muted">{{ $description }}</p>
            @endif
        </div>
    </div>

    <div class="space-y-5">
        {{ $slot }}
    </div>
</section>
