@props([
    'icon',
    'label',
])

<div class="flex items-center gap-1.5">
    <dt class="inline-flex items-center gap-1.5 text-ink-muted">
        <x-dynamic-component :component="'heroicon-o-'.$icon" class="size-4 shrink-0" aria-hidden="true" />
        <span>{{ $label }}</span>
    </dt>
    <dd class="font-bold text-ink">{{ $slot }}</dd>
</div>
