@props([
    'steps',
])

<ol class="mt-4 space-y-4">
    @foreach ($steps as $step)
        <li class="flex gap-4">
            <span
                class="flex size-9 shrink-0 items-center justify-center rounded-full border border-line-strong bg-surface font-bold text-ink"
                aria-hidden="true"
            >
                {{ $loop->iteration }}
            </span>
            <div>
                <h4 class="font-bold text-ink">{{ $step['title'] }}</h4>
                <p class="max-w-prose text-base leading-relaxed text-ink-muted">{{ $step['description'] }}</p>
            </div>
        </li>
    @endforeach
</ol>
