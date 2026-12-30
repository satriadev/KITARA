@props([
    'preview',
])

<figure>
    <x-ui.card>
        <x-slot:header>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-lg font-bold text-ink">{{ $preview['job_title'] }}</p>
                    <p class="mt-1 text-sm text-ink-muted">
                        {{ $preview['employer'] }} &middot; {{ $preview['location'] }}
                    </p>
                </div>
                <x-job.match-badge :percentage="$preview['match_percentage']" />
            </div>
        </x-slot:header>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm font-bold text-ink">{{ __('home.hero.preview_matched_label') }}</p>
                <ul class="mt-2 flex flex-wrap gap-2">
                    @foreach ($preview['matched_skills'] as $skill)
                        <li><x-ui.badge>{{ $skill }}</x-ui.badge></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="text-sm font-bold text-ink">{{ __('home.hero.preview_missing_label') }}</p>
                <ul class="mt-2 flex flex-wrap gap-2">
                    @foreach ($preview['missing_skills'] as $skill)
                        <li><x-ui.badge variant="warning">{{ $skill }}</x-ui.badge></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <p class="mt-5 flex items-start gap-2 border-t border-line pt-4 text-sm text-ink">
            <x-heroicon-o-academic-cap class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
            <span>
                <span class="text-ink-muted">{{ __('home.hero.preview_training_prefix') }}</span>
                <span class="font-bold">{{ $preview['suggested_training'] }}</span>
            </span>
        </p>

        <div class="mt-5 border-t border-line pt-4">
            <p class="text-sm font-bold text-ink">{{ __('home.hero.preview_accommodations_label') }}</p>
            <ul class="mt-2 flex flex-wrap gap-2">
                @foreach ($preview['accommodations'] as $accommodation)
                    <li><x-ui.badge variant="accent">{{ $accommodation }}</x-ui.badge></li>
                @endforeach
            </ul>
        </div>
    </x-ui.card>

    <figcaption class="mt-3 text-sm text-ink-muted">
        {{ __('home.hero.preview_caption') }}
    </figcaption>
</figure>
