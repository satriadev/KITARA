@props([
    'lesson',
])

<article
    x-show="filterLevel === 'all' || filterLevel === '{{ $lesson->level }}'"
    class="flex flex-col rounded-xl border border-line bg-surface p-5 transition-colors hover:bg-surface-alt"
>
    <div class="flex-1 space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-ink-muted">
            <span>Level {{ $lesson->level }} &middot; {{ $lesson->category }}</span>
            <span class="tabular-nums">{{ $lesson->questions_count }} soal</span>
        </div>

        <h2 class="text-xl font-bold leading-snug text-ink">{{ $lesson->title }}</h2>
        <p class="line-clamp-2 text-sm leading-relaxed text-ink-muted">{{ $lesson->description }}</p>
    </div>

    <div class="mt-5 flex items-center justify-between gap-3 border-t border-line pt-4">
        <span class="text-sm text-ink-muted">{{ $lesson->system_tag }} &middot; {{ $lesson->estimated_duration }}</span>
        <x-ui.button
            :href="route('sign-lessons.show', $lesson)"
            :aria-label="'Buka materi: '.$lesson->title"
            variant="secondary"
            class="shrink-0"
        >Buka materi</x-ui.button>
    </div>
</article>
