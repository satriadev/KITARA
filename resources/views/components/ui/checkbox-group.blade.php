@props([
    'name',
    'legend',
    'options',
    'selected' => null,
    'hint' => null,
    'required' => false,
    'idPrefix' => null,
    'columns' => 1,
])
<fieldset
    id="{{ $idPrefix ?? $name }}"
    @if ($hint || $errors->has($name)) aria-describedby="{{ collect([$hint ? ($idPrefix ?? $name).'-hint' : null, $errors->has($name) ? ($idPrefix ?? $name).'-error' : null])->filter()->implode(' ') }}" @endif
    {{ $attributes }}
>
    <legend class="font-bold text-ink">
        {{ $legend }}
        @if ($required)
            <span class="font-normal text-ink-muted">(wajib)</span>
        @endif
    </legend>

    @if ($hint)
        <p id="{{ $idPrefix ?? $name }}-hint" class="mt-1 text-sm text-ink-muted">{{ $hint }}</p>
    @endif

    <div @class([
        'mt-1',
        'grid gap-x-4 sm:grid-cols-2' => $columns === 2,
        'grid gap-x-4 sm:grid-cols-3' => $columns === 3,
    ])>
        @foreach ($options as $optValue => $optLabel)
            <label for="{{ $idPrefix ?? $name }}-{{ $loop->index }}" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                <input
                    id="{{ $idPrefix ?? $name }}-{{ $loop->index }}"
                    type="checkbox"
                    name="{{ $name }}[]"
                    value="{{ $optValue }}"
                    class="size-5 shrink-0 accent-brand"
                    @checked(collect(old($name, $selected ?? []))->contains($optValue))
                />
                <span>{{ $optLabel }}</span>
            </label>
        @endforeach
    </div>

    @if ($errors->has($name))
        <p id="{{ $idPrefix ?? $name }}-error" class="mt-1 flex items-center gap-1 text-sm font-bold text-danger-ink">
            <x-heroicon-o-exclamation-circle class="size-5 shrink-0 text-danger-icon" />
            <span>{{ $errors->first($name) }}</span>
        </p>
    @endif
</fieldset>
