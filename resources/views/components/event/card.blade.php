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

    <p class="mt-1 text-sm text-ink-muted">
        {{ $event->starts_at->translatedFormat('d M Y, H:i') }} &middot;
        {{ $event->is_online ? 'Daring' : $event->location }} &middot; {{ $event->city }}
    </p>

    <p class="mt-2 text-ink">{{ $event->organizer_name }}</p>

    <ul class="mt-3 flex flex-wrap gap-1" aria-label="Kebutuhan acara">
        @foreach ($event->needs['types'] as $needType)
            <li>
                <x-ui.badge variant="accent">
                    {{ \App\Enums\EventNeedType::from($needType)->label() }}
                </x-ui.badge>
            </li>
        @endforeach
    </ul>

    <p class="mt-3">
        <x-ui.button :href="route('events.show', $event)" variant="secondary">Lihat Detail</x-ui.button>
    </p>
</article>
