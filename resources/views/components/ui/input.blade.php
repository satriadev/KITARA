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
<div class="relative" @if ($type === 'password') x-data="passwordToggle" @endif>
    <input
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        @if ($type === 'password')
            :type="show ? 'text' : 'password'"
        @else
            type="{{ $type }}"
        @endif
        value="{{ $type === 'password' ? '' : old($name, $value ?? '') }}"
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        @if ($hintId || $error) aria-describedby="{{ collect([$hintId, $error ? $errorId : null])->filter()->implode(' ') }}" @endif
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->merge(['class' => 'block min-h-11 w-full rounded-lg border border-line-strong bg-surface text-ink placeholder:text-ink-muted disabled:bg-surface-sunken '.match (true) { $type === 'password' => 'px-3 py-2 pr-11', $type === 'file' => 'p-0 file:mr-3 file:min-h-11 file:cursor-pointer file:rounded-l-lg file:border-0 file:border-r file:border-line file:bg-surface-alt file:px-4 file:text-sm file:font-bold file:text-ink hover:file:bg-surface-sunken', default => 'px-3 py-2' }]) }}
    />

    @if ($type === 'password')
        <button
            type="button"
            @click="toggle()"
            :aria-pressed="show.toString()"
            :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
            aria-label="Tampilkan kata sandi"
            aria-controls="{{ $id ?? $name }}"
            class="absolute inset-y-0 right-0 inline-flex min-w-11 items-center justify-center rounded-r-lg text-ink-muted hover:bg-brand-soft hover:text-ink"
        >
            <x-heroicon-o-eye x-show="!show" class="size-5" aria-hidden="true" />
            <x-heroicon-o-eye-slash x-show="show" x-cloak class="size-5" aria-hidden="true" />
        </button>
    @endif
</div>
