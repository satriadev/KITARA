@props([
    'name',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'autocomplete' => null,
    'placeholder' => null,
    'required' => false,
])
@aware(['hintId' => null, 'errorId' => null, 'error' => null])
<input
    id="{{ $id ?? $name }}"
    name="{{ $name }}"
    type="{{ $type }}"
    value="{{ $type === 'password' ? '' : old($name, $value ?? '') }}"
    @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
    @if ($placeholder) placeholder="{{ $placeholder }}" @endif
    @if ($required) required @endif
    @if ($hintId || $error) aria-describedby="{{ collect([$hintId, $error ? $errorId : null])->filter()->implode(' ') }}" @endif
    @if ($error) aria-invalid="true" @endif
    {{ $attributes->merge(['class' => 'block min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink placeholder:text-ink-muted disabled:bg-surface-sunken']) }}
/>
