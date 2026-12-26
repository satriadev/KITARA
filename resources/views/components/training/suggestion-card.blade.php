@props([
    'training',
])

<article class="group flex flex-col justify-between rounded-xl border border-line bg-surface p-4 shadow-sm transition hover:border-brand hover:shadow-md sm:p-5">
    <div class="space-y-2.5">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg bg-info-surface text-brand" aria-hidden="true">
                <x-heroicon-o-academic-cap class="size-5" />
            </span>
            <x-ui.badge variant="brand">{{ $training->category->label() }}</x-ui.badge>
        </div>

        <h3 class="font-bold text-ink group-hover:text-brand">
            <a href="{{ route('trainings.show', $training) }}" class="focus-visible:rounded">
                {{ $training->title }}
            </a>
        </h3>

        <div class="inline-flex items-start gap-1.5 rounded-lg bg-surface-alt p-2.5 text-xs text-ink-muted sm:text-sm">
            <x-heroicon-o-check-badge class="mt-0.5 size-4 shrink-0 text-brand" aria-hidden="true" />
            <span>Membantu keahlian: {{ $training->skills->pluck('name')->join(', ') }}</span>
        </div>
    </div>

    <div class="mt-4 pt-2">
        <x-ui.button :href="route('trainings.show', $training)" variant="secondary" class="w-full">
            <span>Mulai Pelatihan</span>
            <x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
        </x-ui.button>
    </div>
</article>
