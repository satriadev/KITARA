@props([
    'step',
    'iteration',
    'isCompleted' => false,
    'training',
])

<x-ui.card
    as="section"
    :aria-labelledby="'step-heading-'.$iteration"
    class="relative overflow-hidden transition-all {{ $isCompleted ? 'border-success-line/80 bg-success-surface/20' : 'border-line hover:border-line-strong' }}"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:gap-5">
        <div class="flex shrink-0 items-center gap-3 sm:flex-col sm:items-center">
            @if ($isCompleted)
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-success-surface text-success-icon ring-2 ring-success-line" aria-label="Langkah selesai">
                    <x-heroicon-s-check class="size-6" aria-hidden="true" />
                </span>
            @else
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-info-surface font-bold text-brand ring-2 ring-info-line" aria-label="Langkah {{ $iteration }}">
                    {{ $iteration }}
                </span>
            @endif
        </div>

        <div class="min-w-0 flex-1 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="step-heading-{{ $iteration }}" class="text-lg font-bold text-ink sm:text-xl">
                    Langkah {{ $iteration }}: {{ $step['title'] }}
                </h2>
                @if ($isCompleted)
                    <x-ui.badge variant="success">
                        <x-heroicon-s-check class="size-3.5" aria-hidden="true" />
                        <span>Selesai</span>
                    </x-ui.badge>
                @endif
            </div>

            <p id="step-body-{{ $iteration }}" class="text-ink leading-relaxed">
                {{ $step['body'] }}
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                @can('saveProgress', \App\Models\Training::class)
                    @if ($isCompleted)
                        <span class="inline-flex items-center gap-1.5 text-sm font-bold text-success-ink">
                            <x-heroicon-s-check-circle class="size-4 text-success-icon" aria-hidden="true" />
                            Langkah ini telah diselesaikan
                        </span>
                    @else
                        <form method="post" action="{{ route('trainings.steps.store', $training) }}">
                            @csrf
                            <input type="hidden" name="step" value="{{ $iteration }}">
                            <x-ui.button type="submit" variant="primary">
                                <x-heroicon-o-check class="size-4" aria-hidden="true" />
                                <span>Tandai langkah selesai</span>
                            </x-ui.button>
                        </form>
                    @endif
                @endcan

                <x-a11y.speak-button target="step-body-{{ $iteration }}" />
            </div>
        </div>
    </div>
</x-ui.card>
