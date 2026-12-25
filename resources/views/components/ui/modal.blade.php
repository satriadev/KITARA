@props([
    'id',
    'title',
    'closeLabel' => 'Tutup',
])
<div x-data="modal">
    @isset($trigger)
        <div @click="open($refs.dialog)">{{ $trigger }}</div>
    @endisset

    <dialog
        id="{{ $id }}"
        x-ref="dialog"
        aria-labelledby="{{ $id }}-title"
        @click.self="close($refs.dialog)"
        {{ $attributes->merge(['class' => 'm-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-lg border border-line bg-surface p-0 text-ink shadow-lg backdrop:bg-black/60']) }}
    >
        <div class="flex items-start justify-between gap-4 p-6 pb-0">
            <h2 id="{{ $id }}-title" class="text-xl font-bold">{{ $title }}</h2>
            <form method="dialog">
                <button
                    type="submit"
                    aria-label="{{ $closeLabel }}"
                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg text-ink hover:bg-brand-soft"
                >
                    <x-heroicon-o-x-mark class="size-6" />
                </button>
            </form>
        </div>

        <div class="p-6">{{ $slot }}</div>
    </dialog>
</div>
