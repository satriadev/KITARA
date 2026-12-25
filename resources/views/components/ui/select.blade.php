@props([
    'name',
    'id' => null,
    'options',
    'placeholder' => null,
    'selected' => null,
])
@aware(['hintId' => null, 'errorId' => null, 'error' => null])
<select
    id="{{ $id ?? $name }}"
    name="{{ $name }}"
    @if ($hintId || $error) aria-describedby="{{ collect([$hintId, $error ? $errorId : null])->filter()->implode(' ') }}" @endif
    @if ($error) aria-invalid="true" @endif
    {{ $attributes->merge(['class' => 'block min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink disabled:bg-surface-sunken']) }}
>
    @if ($placeholder)
        <option value="" disabled hidden @selected(old($name, $selected) === null || old($name, $selected) === '')>{{ $placeholder }}</option>
    @endif

    @foreach ($options as $optValue => $optLabel)
        <option value="{{ $optValue }}" @selected((string) old($name, $selected ?? '') === (string) $optValue)>{{ $optLabel }}</option>
    @endforeach
</select>
