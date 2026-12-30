@props([
    'training',
])

<article class="group relative flex flex-col justify-between rounded-xl border border-line bg-surface p-5 shadow-sm transition hover:border-brand hover:shadow-md sm:p-6">
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-ui.badge variant="brand">{{ $training->category->label() }}</x-ui.badge>
            @if (count($training->steps) > 0 && count($training->progress->first()?->completed_steps ?? []) === count($training->steps))
                <x-ui.badge variant="success">
                    <x-heroicon-s-check-circle class="size-3.5" aria-hidden="true" />
                    <span>Modul selesai</span>
                </x-ui.badge>
            @endif
        </div>

        <h2 class="mt-3 text-lg font-bold text-ink sm:text-xl">
            <a href="{{ route('trainings.show', $training) }}" class="inline-flex items-center gap-1.5 hover:text-brand focus-visible:rounded">
                {{ $training->title }}
            </a>
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-ink-muted sm:text-base">
            {{ $training->summary }}
        </p>
    </div>

    <div class="mt-5 space-y-3 border-t border-line/60 pt-4">
        @cannot('saveProgress', \App\Models\Training::class)
            <p class="text-xs text-ink-muted">Mode baca saja &middot; {{ count($training->steps) }} langkah</p>
            <div class="pt-1">
                <x-ui.button :href="route('trainings.show', $training)" variant="secondary" class="w-full">
                    <span>Baca Modul</span>
                    <x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                </x-ui.button>
            </div>
        @else
        <div class="flex items-center justify-between text-xs font-bold sm:text-sm">
            <span class="text-ink">Progres Modul</span>
            @if (count($training->steps) > 0 && count($training->progress->first()?->completed_steps ?? []) === count($training->steps))
                <span class="inline-flex items-center gap-1 text-success-ink">
                    <x-heroicon-s-check-circle class="size-4 shrink-0 text-success-icon" aria-hidden="true" />
                    <span>Selesai</span>
                </span>
            @elseif (($training->progress->first()?->completed_steps ?? []) === [])
                <span class="inline-flex items-center gap-1 text-ink-muted">
                    <x-heroicon-o-clock class="size-4 shrink-0" aria-hidden="true" />
                    <span>Belum mulai</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-brand">
                    <x-heroicon-o-arrow-path class="size-4 shrink-0" aria-hidden="true" />
                    <span>Sedang berjalan</span>
                </span>
            @endif
        </div>

        <progress
            @class([
                'h-2.5 w-full overflow-hidden rounded-full bg-neutral-200 [&::-webkit-progress-bar]:rounded-full [&::-webkit-progress-bar]:bg-neutral-200 [&::-webkit-progress-value]:rounded-full',
                '[&::-moz-progress-bar]:bg-success-600 [&::-webkit-progress-value]:bg-success-600 accent-success-600' => count($training->progress->first()?->completed_steps ?? []) > 0,
                '[&::-moz-progress-bar]:bg-brand [&::-webkit-progress-value]:bg-brand accent-brand' => count($training->progress->first()?->completed_steps ?? []) === 0,
            ])
            value="{{ count($training->progress->first()?->completed_steps ?? []) }}"
            max="{{ count($training->steps) }}"
            aria-label="Progres modul {{ $training->title }}"
        ></progress>

        <p class="text-xs text-ink-muted">
            @if (count($training->steps) > 0 && count($training->progress->first()?->completed_steps ?? []) === count($training->steps))
                Selesai &middot; {{ count($training->steps) }} dari {{ count($training->steps) }} langkah
            @elseif (($training->progress->first()?->completed_steps ?? []) === [])
                Belum mulai &middot; {{ count($training->steps) }} langkah
            @else
                {{ count($training->progress->first()?->completed_steps ?? []) }} dari {{ count($training->steps) }} langkah selesai
            @endif
        </p>

        <div class="pt-1">
            @if (count($training->steps) > 0 && count($training->progress->first()?->completed_steps ?? []) === count($training->steps))
                <x-ui.button :href="route('trainings.show', $training)" variant="secondary" class="w-full">
                    <span>Tinjau Modul</span>
                    <x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                </x-ui.button>
            @elseif (($training->progress->first()?->completed_steps ?? []) === [])
                <x-ui.button :href="route('trainings.show', $training)" variant="primary" class="w-full">
                    <span>Mulai Pelatihan</span>
                    <x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                </x-ui.button>
            @else
                <x-ui.button :href="route('trainings.show', $training)" variant="primary" class="w-full">
                    <span>Lanjutkan Pelatihan</span>
                    <x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                </x-ui.button>
            @endif
        </div>
        @endcannot
    </div>
</article>
