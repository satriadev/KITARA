@props([
    'feature',
    'title',
    'description',
    'badgeSoon',
])

<article class="flex h-full flex-col rounded-lg border border-line bg-surface p-6">
    <div class="flex items-start justify-between gap-3">
        <x-dynamic-component
            :component="'heroicon-o-'.$feature['icon']"
            class="size-5 shrink-0 text-ink-muted"
            aria-hidden="true"
        />

        @if ($feature['status'] !== 'ready')
            <x-ui.badge>{{ $badgeSoon }}</x-ui.badge>
        @endif
    </div>

    <h3 class="mt-4 text-lg font-bold text-ink">
        @if ($feature['status'] === 'ready' && isset($feature['route']))
            <a href="{{ route($feature['route']) }}" class="underline-offset-4 hover:text-brand hover:underline">
                {{ $title }}
            </a>
        @elseif ($feature['status'] === 'ready' && isset($feature['anchor']))
            <a href="{{ $feature['anchor'] }}" class="underline-offset-4 hover:text-brand hover:underline">
                {{ $title }}
            </a>
        @else
            {{ $title }}
        @endif
    </h3>

    <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-muted">{{ $description }}</p>
</article>
