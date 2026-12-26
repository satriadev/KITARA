@props([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'required' => false,
    'hint' => null,
])

<div class="flex flex-col gap-1">
    <label for="{{ $id ?? $name }}" class="flex min-h-11 cursor-pointer items-start gap-3 text-ink">
        <input
            id="{{ $id ?? $name }}"
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value }}"
            class="mt-1 size-5 shrink-0 accent-brand"
            @checked($checked)
            @if ($required) required @endif
            @if ($hint || $errors->has($name)) aria-describedby="{{ collect([$hint ? ($id ?? $name).'-hint' : null, $errors->has($name) ? ($id ?? $name).'-error' : null])->filter()->implode(' ') }}" @endif
        />
        <span class="leading-relaxed">{{ $slot }}</span>
    </label>

    @if ($hint)
        <p id="{{ $id ?? $name }}-hint" class="pl-8 text-sm text-ink-muted">{{ $hint }}</p>
    @endif

    @if ($errors->has($name))
        <p id="{{ $id ?? $name }}-error" class="flex items-center gap-1 pl-8 text-sm font-bold text-danger-ink">
            <x-heroicon-o-exclamation-circle class="size-5 shrink-0 text-danger-icon" aria-hidden="true" />
            <span>{{ $errors->first($name) }}</span>
        </p>
    @endif
</div>
