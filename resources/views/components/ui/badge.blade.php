@props([
    'variant' => 'neutral',
])
<span
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full border border-transparent px-2.5 py-0.5 text-sm font-bold '.match ($variant) { 'brand' => 'bg-info-surface text-info-ink', 'primary' => 'bg-brand text-on-brand', 'accent' => 'bg-accent text-primary-950', 'success' => 'bg-success-surface text-success-ink', 'warning' => 'bg-warning-surface text-warning-ink', 'danger' => 'bg-danger-surface text-danger-ink', default => 'bg-neutral-100 text-neutral-800', }]) }}
>{{ $slot }}</span>
