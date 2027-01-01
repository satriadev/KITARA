@props([
    'title',
    'description',
])

<li class="flex items-start gap-3">
    <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0 text-brand" aria-hidden="true" />
    <div>
        <h3 class="text-lg font-bold text-ink">{{ $title }}</h3>
        <p class="mt-1 max-w-prose text-base leading-relaxed text-ink-muted">{{ $description }}</p>
    </div>
</li>
