@props([
    'text' => null,
    'target' => null,
    'unsupported' => 'Peramban ini tidak mendukung fitur bacakan.',
])
<div
    x-data="speech"
    data-speak-text="{{ $text }}"
    data-speak-target="{{ $target }}"
    class="inline-flex flex-col gap-1"
>
    <x-ui.button
        type="button"
        variant="secondary"
        @click="toggle($root.dataset.speakText, $root.dataset.speakTarget)"
        x-bind:aria-pressed="speaking.toString()"
        x-bind:disabled="!supported"
    >
        <span x-show="!speaking" class="inline-flex items-center gap-2">
            <x-heroicon-o-speaker-wave class="size-5" />
            <span>Bacakan</span>
        </span>
        <span x-show="speaking" x-cloak class="inline-flex items-center gap-2">
            <x-heroicon-o-stop class="size-5" />
            <span>Berhenti</span>
        </span>
    </x-ui.button>

    <p x-show="!supported" x-cloak class="text-sm text-ink-muted">
        {{ $unsupported }}
    </p>
</div>
