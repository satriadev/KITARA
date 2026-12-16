@props([
    'scoredJob',
])
<article class="rounded-lg border border-line bg-surface p-4 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <h2 class="text-lg font-bold text-ink">
            <a href="{{ route('jobs.show', $scoredJob->job) }}" class="hover:text-brand">{{ $scoredJob->job->title }}</a>
        </h2>
        <x-job.match-badge :percentage="$scoredJob->match->percentage" />
    </div>

    <p class="mt-1 text-sm text-ink-muted">
        {{ $scoredJob->job->employer->name }} &middot; {{ $scoredJob->job->location }} &middot; {{ $scoredJob->job->work_type->label() }}
    </p>

    <div class="mt-3 grid gap-3 sm:grid-cols-2">
        <div>
            <h3 class="text-sm font-bold text-ink">Keahlian yang cocok</h3>
            <ul class="mt-1 list-disc pl-5 text-sm text-ink">
                @forelse ($scoredJob->job->skills as $skill)
                    @if (in_array($skill->id, $scoredJob->match->matchedSkillIds, true))
                        <li>{{ $skill->name }}</li>
                    @endif
                @empty
                @endforelse
            </ul>
            @if ($scoredJob->match->matchedSkillIds === [])
                <p class="mt-1 text-sm text-ink-muted">Belum ada yang cocok.</p>
            @endif
        </div>

        <div>
            <h3 class="text-sm font-bold text-ink">Masih kurang</h3>
            <ul class="mt-1 list-disc pl-5 text-sm text-ink">
                @foreach ($scoredJob->job->skills as $skill)
                    @if (in_array($skill->id, $scoredJob->match->missingSkillIds, true))
                        <li>{{ $skill->name }}</li>
                    @endif
                @endforeach
            </ul>
            @if ($scoredJob->match->missingSkillIds === [])
                <p class="mt-1 text-sm text-ink-muted">Semua syarat terpenuhi.</p>
            @endif
        </div>
    </div>

    @if ($scoredJob->job->accommodations->isNotEmpty())
        <ul class="mt-3 flex flex-wrap gap-1" aria-label="Akomodasi yang disediakan">
            @foreach ($scoredJob->job->accommodations as $accommodation)
                <li><x-ui.badge variant="accent">{{ $accommodation->name }}</x-ui.badge></li>
            @endforeach
        </ul>
    @endif

    <p class="mt-3">
        <x-ui.button :href="route('jobs.show', $scoredJob->job)" variant="secondary">Lihat Detail</x-ui.button>
    </p>
</article>
