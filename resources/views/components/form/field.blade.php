<div class="flex flex-col gap-1">
    <label for="{{ $inputId }}" class="font-bold text-ink">{{ $label }}</label>

    @if ($hintId)
        <p id="{{ $hintId }}" class="text-sm text-ink-muted">{{ $hint }}</p>
    @endif

    {{ $slot }}

    @if ($error)
        <p id="{{ $errorId }}" class="flex items-center gap-1 text-sm font-bold text-danger-ink">
            <x-heroicon-o-exclamation-circle class="size-5 shrink-0 text-danger-icon" aria-hidden="true" />
            <span>{{ $error }}</span>
        </p>
    @endif
</div>
