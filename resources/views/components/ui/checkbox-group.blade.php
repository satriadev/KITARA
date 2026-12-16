@props([
    'name',
    'legend',
    'options',
    'selected' => null,
    'hint' => null,
    'required' => false,
])
<fieldset
    id="{{ $name }}"
    @if ($hint || $errors->has($name)) aria-describedby="{{ collect([$hint ? $name.'-hint' : null, $errors->has($name) ? $name.'-error' : null])->filter()->implode(' ') }}" @endif
    {{ $attributes }}
>
    <legend class="font-bold text-ink">
        {{ $legend }}
        @if ($required)
            <span class="font-normal text-ink-muted">(wajib)</span>
        @endif
    </legend>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1 text-sm text-ink-muted">{{ $hint }}</p>
    @endif

    <div class="mt-1">
        @foreach ($options as $optValue => $optLabel)
            <label for="{{ $name }}-{{ $loop->index }}" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                <input
                    id="{{ $name }}-{{ $loop->index }}"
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
        <p id="{{ $name }}-error" class="mt-1 flex items-center gap-1 text-sm font-bold text-danger-ink">
            <x-heroicon-o-exclamation-circle class="size-5 shrink-0 text-danger-icon" />
            <span>{{ $errors->first($name) }}</span>
        </p>
    @endif
</fieldset>
