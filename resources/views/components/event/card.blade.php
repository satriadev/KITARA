@props([
    'event',
])
<article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-5 shadow-sm transition-all hover:border-brand/40 hover:shadow-md">
    <div class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            @if ($event->category)
                <x-ui.badge variant="brand">{{ $event->category }}</x-ui.badge>
            @else
                <span class="inline-block"></span>
            @endif
            <span class="text-xs font-semibold text-ink-muted">{{ $event->participants_count }} peserta</span>
        </div>

        <h2 class="text-lg font-bold text-ink">
            <a href="{{ route('events.show', $event) }}" class="hover:text-brand transition-colors">{{ $event->title }}</a>
        </h2>

        <x-event.meta-line :event="$event" />

        <p class="text-sm font-medium text-ink">{{ $event->organizer_name }}</p>

        <x-event.need-badges :event="$event" />
    </div>

    <div class="mt-4 pt-3 border-t border-line/60">
        <x-ui.button
            :href="route('events.show', $event)"
            :aria-label="'Lihat detail acara: '.$event->title"
            variant="secondary"
            class="w-full justify-center"
        >Lihat Detail</x-ui.button>
    </div>
</article>
