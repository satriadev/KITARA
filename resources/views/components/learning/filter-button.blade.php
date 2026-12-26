@props([
    'model',
    'value',
    'label',
])

<button
    type="button"
    @click="{{ $model }} = '{{ $value }}'"
    :aria-pressed="{{ $model }} === '{{ $value }}'"
    class="inline-flex min-h-11 items-center rounded-lg border px-4 text-sm font-bold transition-colors"
    :class="{{ $model }} === '{{ $value }}' ? 'border-brand bg-brand text-on-brand' : 'border-line-strong bg-surface text-ink hover:bg-surface-alt'"
>{{ $label }}</button>
