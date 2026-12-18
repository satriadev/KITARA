@props([
    'training',
])
<article class="rounded-lg border border-line bg-surface p-4 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <h2 class="text-lg font-bold text-ink">
            <a href="{{ route('trainings.show', $training) }}" class="hover:text-brand">{{ $training->title }}</a>
        </h2>
        <x-ui.badge variant="brand">{{ $training->category->label() }}</x-ui.badge>
    </div>

    <p class="mt-2 text-ink-muted">{{ $training->summary }}</p>

    <div class="mt-3 space-y-1">
        <progress
            class="h-3 w-full accent-brand"
            value="{{ count($training->progress->first()?->completed_steps ?? []) }}"
            max="{{ count($training->steps) }}"
            aria-label="Progres modul {{ $training->title }}"
        ></progress>
        <p class="text-sm text-ink-muted">
            @if (count($training->steps) > 0 && count($training->progress->first()?->completed_steps ?? []) === count($training->steps))
                Selesai &middot; {{ count($training->steps) }} dari {{ count($training->steps) }} langkah
            @elseif (($training->progress->first()?->completed_steps ?? []) === [])
                Belum mulai &middot; {{ count($training->steps) }} langkah
            @else
                {{ count($training->progress->first()?->completed_steps ?? []) }} dari {{ count($training->steps) }} langkah selesai
            @endif
        </p>
    </div>

    @if (count($training->steps) > 0 && count($training->progress->first()?->completed_steps ?? []) === count($training->steps))
        <p class="mt-2">
            <x-ui.badge variant="success">Modul selesai</x-ui.badge>
        </p>
    @endif
</article>
