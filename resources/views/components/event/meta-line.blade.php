@props([
    'event',
    'class' => 'mt-1 text-sm text-ink-muted',
    'withParticipants' => false,
])
<p {{ $attributes->merge(['class' => $class]) }}>
    {{ $event->starts_at->translatedFormat('d M Y, H:i') }} &middot;
    {{ $event->is_online ? 'Daring' : $event->location }} &middot; {{ $event->city }}@if ($withParticipants) &middot;
        {{ $event->participants_count }} peserta
    @endif
</p>
