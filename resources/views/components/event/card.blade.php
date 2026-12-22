@props([
    'event',
])
<article class="rounded-lg border border-line bg-surface p-4 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <h2 class="text-lg font-bold text-ink">
            <a href="{{ route('events.show', $event) }}" class="hover:text-brand">{{ $event->title }}</a>
        </h2>
        <span class="text-sm font-bold text-ink-muted">{{ $event->participants_count }} peserta</span>
    </div>

    <x-event.meta-line :event="$event" />

    <p class="mt-2 text-ink">{{ $event->organizer_name }}</p>

    <x-event.need-badges :event="$event" />

    <p class="mt-3">
        <x-ui.button
            :href="route('events.show', $event)"
            :aria-label="'Lihat detail acara: '.$event->title"
            variant="secondary"
        >Lihat Detail</x-ui.button>
    </p>
</article>
