@props([
    'name',
    'id' => null,
    'rows' => 4,
    'value' => null,
    'maxlength' => null,
    'placeholder' => null,
])
@aware(['hintId' => null, 'errorId' => null, 'error' => null])
<div x-data="charCount({{ (int) ($maxlength ?? 0) }})">
    <textarea
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($hintId || $error || $maxlength) aria-describedby="{{ collect([$hintId, $error ? $errorId : null, $maxlength ? ($id ?? $name).'-count' : null])->filter()->implode(' ') }}" @endif
        @if ($error) aria-invalid="true" @endif
        @input="update($event.target.value)"
        {{ $attributes->merge(['class' => 'block min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink placeholder:text-ink-muted disabled:bg-surface-sunken']) }}
    >{{ old($name, $value ?? '') }}</textarea>

    @if ($maxlength)
        <p id="{{ $id ?? $name }}-count" aria-live="polite" class="mt-1 text-sm text-ink-muted">
            <span x-text="count">0</span>/{{ $maxlength }} karakter
        </p>
    @endif
</div>
