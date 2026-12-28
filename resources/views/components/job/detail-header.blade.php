@props([
    'job',
])
<header class="space-y-4 border-b border-line pb-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <span
                aria-hidden="true"
                class="inline-flex size-14 shrink-0 items-center justify-center rounded-xl border border-line bg-brand-soft text-lg font-bold text-brand"
            >{{ mb_strtoupper(mb_substr(trim($job->employer->name), 0, 2)) }}</span>

            <div>
                <h1 id="job-title" class="text-2xl font-bold text-ink">{{ $job->title }}</h1>
                <p class="mt-1 flex items-center gap-1.5 text-sm text-ink-muted">
                    <span>{{ $job->employer->name }}</span>
                    <x-heroicon-o-check-badge class="size-4 shrink-0 text-brand" aria-hidden="true" />
                </p>
            </div>
        </div>

        <x-a11y.speak-button target="job-description" />
    </div>

    <ul class="flex flex-wrap gap-2 text-sm" aria-label="Informasi ringkas lowongan">
        <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface-alt px-3 py-1.5 text-ink">
            <x-heroicon-o-map-pin class="size-4 shrink-0 text-ink-muted" aria-hidden="true" />
            <span>{{ $job->location }}</span>
        </li>
        <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface-alt px-3 py-1.5 text-ink">
            <x-heroicon-o-briefcase class="size-4 shrink-0 text-ink-muted" aria-hidden="true" />
            <span>{{ $job->work_type->label() }}</span>
        </li>
        @if ($job->salary_note)
            <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface-alt px-3 py-1.5 text-ink">
                <x-heroicon-o-banknotes class="size-4 shrink-0 text-ink-muted" aria-hidden="true" />
                <span>{{ $job->salary_note }}</span>
            </li>
        @endif
        @if ($job->deadline_at)
            <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface-alt px-3 py-1.5 text-ink">
                <x-heroicon-o-calendar-days class="size-4 shrink-0 text-ink-muted" aria-hidden="true" />
                <span>Tenggat: {{ $job->deadline_at->translatedFormat('d M Y') }}</span>
            </li>
        @endif
    </ul>
</header>
