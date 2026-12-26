@use('App\Enums\JobStatus')

@props([
    'summary',
])

<dl class="grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-line bg-line lg:grid-cols-4">
    <div class="space-y-1 bg-surface p-4 sm:p-5">
        <dt class="text-sm text-ink-muted">Total lowongan</dt>
        <dd class="text-3xl font-bold tabular-nums text-ink">{{ $summary->total }}</dd>
    </div>
    <div class="space-y-1 bg-surface p-4 sm:p-5">
        <dt class="text-sm text-ink-muted">Tayang</dt>
        <dd class="text-3xl font-bold tabular-nums text-ink">{{ $summary->countFor(JobStatus::Approved) }}</dd>
    </div>
    <div class="space-y-1 bg-surface p-4 sm:p-5">
        <dt class="text-sm text-ink-muted">Menunggu moderasi</dt>
        <dd class="text-3xl font-bold tabular-nums text-ink">{{ $summary->countFor(JobStatus::Pending) }}</dd>
    </div>
    <div class="space-y-1 bg-surface p-4 sm:p-5">
        <dt class="text-sm text-ink-muted">Lamaran masuk</dt>
        <dd class="flex flex-wrap items-baseline gap-x-2 text-3xl font-bold tabular-nums text-ink">
            <span>{{ $summary->totalApplications() }}</span>
            @if ($summary->newApplications() > 0)
                <span class="text-sm font-bold text-brand">{{ $summary->newApplications() }} baru</span>
            @endif
        </dd>
    </div>
</dl>
