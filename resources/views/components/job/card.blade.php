@props([
    'scoredJob',
])
<article class="space-y-4 rounded-lg border border-line bg-surface p-5 shadow-sm md:p-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-ink">
                <a href="{{ route('jobs.show', $scoredJob->job) }}" class="hover:text-brand">
                    {{ $scoredJob->job->title }}
                </a>
            </h2>
            <p class="mt-1 text-sm text-ink-muted">
                {{ $scoredJob->job->employer->name }} &middot; {{ $scoredJob->job->location }}
                &middot; {{ $scoredJob->job->work_type->label() }}
            </p>
        </div>
        @if ($scoredJob->match !== null)
            <x-job.match-badge :percentage="$scoredJob->match->percentage" />
        @endif
    </div>

    @if ($scoredJob->match !== null)
        <div class="flex flex-wrap items-start gap-x-6 gap-y-3">
            <section aria-labelledby="matched-skills-{{ $scoredJob->job->id }}" class="flex flex-wrap items-center gap-2">
                <h3 id="matched-skills-{{ $scoredJob->job->id }}" class="text-sm font-bold text-ink">
                    Keahlian cocok:
                </h3>
                <ul class="flex flex-wrap gap-2">
                    @foreach ($scoredJob->job->skills as $skill)
                        @if (in_array($skill->id, $scoredJob->match->matchedSkillIds, true))
                            <li><x-ui.badge>{{ $skill->name }}</x-ui.badge></li>
                        @endif
                    @endforeach
                </ul>
                @if ($scoredJob->match->matchedSkillIds === [])
                    <p class="text-sm text-ink-muted">Belum ada keahlian yang cocok.</p>
                @endif
            </section>

            <section aria-labelledby="missing-skills-{{ $scoredJob->job->id }}" class="flex flex-wrap items-center gap-2">
                <h3 id="missing-skills-{{ $scoredJob->job->id }}" class="text-sm font-bold text-ink">
                    Kekurangan:
                </h3>
                @if ($scoredJob->match->missingSkillIds === [])
                    <p class="text-sm text-ink-muted">Semua syarat terpenuhi.</p>
                @else
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($scoredJob->job->skills as $skill)
                            @if (in_array($skill->id, $scoredJob->match->missingSkillIds, true))
                                <li><x-ui.badge variant="neutral">{{ $skill->name }}</x-ui.badge></li>
                            @endif
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    @elseif ($scoredJob->job->skills->isNotEmpty())
        <section aria-labelledby="required-skills-{{ $scoredJob->job->id }}" class="space-y-2">
            <h3 id="required-skills-{{ $scoredJob->job->id }}" class="text-sm font-bold text-ink">Keahlian yang dibutuhkan:</h3>
            <ul class="flex flex-wrap gap-2">
                @foreach ($scoredJob->job->skills as $skill)
                    <li>
                        <x-ui.badge variant="neutral">
                            {{ $skill->name }}
                            <span class="font-normal">({{ $skill->pivot->type === 'required' ? 'wajib' : 'pelengkap' }})</span>
                        </x-ui.badge>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($scoredJob->job->accommodations->isNotEmpty())
        <ul class="flex flex-wrap gap-2" aria-label="Akomodasi yang disediakan">
            @foreach ($scoredJob->job->accommodations as $accommodation)
                <li><x-ui.badge variant="accent">{{ $accommodation->name }}</x-ui.badge></li>
            @endforeach
        </ul>
    @endif

    <div class="flex flex-wrap items-center gap-2 border-t border-line pt-4">
        <x-ui.button :href="route('jobs.show', $scoredJob->job)" variant="primary">
            Lihat Detail
            <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
        </x-ui.button>
        <x-a11y.speak-button :text="$scoredJob->job->description" />
        <p class="text-sm text-ink-muted">
            Diunggah {{ $scoredJob->job->created_at->diffForHumans() }}
        </p>
    </div>
</article>
