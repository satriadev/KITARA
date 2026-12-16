@props([
    'variant' => 'success',
    'title' => null,
])
<div
    role="{{ in_array($variant, ['warning', 'danger'], true) ? 'alert' : 'status' }}"
    {{ $attributes->merge(['class' => 'flex gap-3 rounded-lg border px-4 py-3 '.match ($variant) { 'warning' => 'border-warning-line bg-warning-surface text-warning-ink', 'danger' => 'border-danger-line bg-danger-surface text-danger-ink', 'info' => 'border-info-line bg-info-surface text-info-ink', default => 'border-success-line bg-success-surface text-success-ink', }]) }}
>
    @if ($variant === 'success')
        <x-heroicon-o-check-circle class="mt-0.5 size-6 shrink-0 text-success-icon" />
    @elseif ($variant === 'warning')
        <x-heroicon-o-exclamation-triangle class="mt-0.5 size-6 shrink-0 text-warning-icon" />
    @elseif ($variant === 'danger')
        <x-heroicon-o-x-circle class="mt-0.5 size-6 shrink-0 text-danger-icon" />
    @else
        <x-heroicon-o-information-circle class="mt-0.5 size-6 shrink-0 text-info-icon" />
    @endif

    <div>
        @if ($title)
            <p class="font-bold">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>
</div>
