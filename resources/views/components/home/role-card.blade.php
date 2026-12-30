@props([
    'title',
    'description',
    'href',
    'cta',
])

<article class="flex h-full flex-col rounded-lg border border-line bg-surface p-6">
    <h3 class="text-xl font-bold text-ink">{{ $title }}</h3>
    <p class="mt-2 flex-1 max-w-prose text-base leading-relaxed text-ink-muted">{{ $description }}</p>

    <div class="mt-6">
        <x-ui.button :href="$href" :aria-label="$cta.' — '.$title">
            {{ $cta }}
        </x-ui.button>
    </div>
</article>
