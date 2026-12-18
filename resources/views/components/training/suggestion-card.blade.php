@props([
    'training',
])
<article class="rounded-lg border border-line bg-surface p-4 shadow-sm">
    <h3 class="font-bold text-ink">
        <a href="{{ route('trainings.show', $training) }}" class="hover:text-brand">{{ $training->title }}</a>
    </h3>
    <p class="mt-1 text-sm text-ink-muted">
        Membantu keahlian: {{ $training->skills->pluck('name')->join(', ') }}
    </p>
    <p class="mt-2">
        <x-ui.button :href="route('trainings.show', $training)" variant="secondary">Mulai Pelatihan</x-ui.button>
    </p>
</article>
