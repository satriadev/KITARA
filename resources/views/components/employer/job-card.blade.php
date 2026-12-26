@use('App\Enums\JobStatus')

<article class="rounded-xl border border-line bg-surface shadow-sm">
    <div class="flex flex-col gap-5 p-5 md:p-6 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1 space-y-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h2 class="text-xl font-bold leading-snug text-ink">{{ $job->title }}</h2>
                <x-ui.badge :variant="$job->status->badgeVariant()">
                    <x-dynamic-component :component="'heroicon-o-'.$job->status->icon()" class="size-4 shrink-0" aria-hidden="true" />
                    <span>{{ $job->status->label() }}</span>
                </x-ui.badge>
            </div>

            <ul class="flex flex-wrap gap-x-4 gap-y-1.5 text-sm text-ink-muted" aria-label="Informasi lowongan">
                <li class="inline-flex items-center gap-1.5">
                    <x-heroicon-o-map-pin class="size-4 shrink-0" aria-hidden="true" />
                    <span>{{ $job->location }}</span>
                </li>
                <li class="inline-flex items-center gap-1.5">
                    <x-heroicon-o-briefcase class="size-4 shrink-0" aria-hidden="true" />
                    <span>{{ $job->work_type->label() }}</span>
                </li>
                @if ($job->salary_note)
                    <li class="inline-flex items-center gap-1.5">
                        <x-heroicon-o-banknotes class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ $job->salary_note }}</span>
                    </li>
                @endif
                @if ($deadline !== null)
                    <li @class([
                        'inline-flex items-center gap-1.5',
                        'font-bold text-danger-ink' => $deadline['tone'] === 'danger',
                        'font-bold text-warning-ink' => $deadline['tone'] === 'warning',
                    ])>
                        <x-dynamic-component :component="'heroicon-o-'.$deadline['icon']" class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ $deadline['label'] }}</span>
                    </li>
                @endif
                <li>{{ $job->skills_count }} keahlian</li>
                <li>{{ $job->accommodations_count }} akomodasi</li>
            </ul>

            @if ($job->status === JobStatus::Pending)
                <div class="flex items-start gap-2.5 rounded-lg border border-warning-line bg-warning-surface px-4 py-3 text-sm text-warning-ink">
                    <x-heroicon-o-clock class="mt-0.5 size-5 shrink-0 text-warning-icon" aria-hidden="true" />
                    <p>{{ $job->status->guidance() }}</p>
                </div>
            @elseif ($job->status === JobStatus::Rejected)
                <div class="flex items-start gap-2.5 rounded-lg border border-danger-line bg-danger-surface px-4 py-3 text-sm text-danger-ink">
                    <x-heroicon-o-exclamation-triangle class="mt-0.5 size-5 shrink-0 text-danger-icon" aria-hidden="true" />
                    <div class="space-y-1">
                        <p class="font-bold">{{ $job->status->guidance() }}</p>
                        @if ($job->moderation_note)
                            <p><span class="font-bold">Catatan moderator:</span> {{ $job->moderation_note }}</p>
                        @endif
                    </div>
                </div>
            @elseif ($job->status === JobStatus::Closed)
                <p class="flex items-center gap-2 text-sm text-ink-muted">
                    <x-heroicon-o-lock-closed class="size-4 shrink-0" aria-hidden="true" />
                    <span>{{ $job->status->guidance() }}</span>
                </p>
            @endif
        </div>

        <x-employer.job-applicants :job="$job" :rows="$applicants" />
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line bg-surface-alt px-5 py-4 md:px-6">
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.button
                :href="route('employer.jobs.applications', $job)"
                :variant="$job->status === JobStatus::Approved ? 'primary' : 'secondary'"
            >
                <x-heroicon-o-users class="size-5 shrink-0" aria-hidden="true" />
                <span>Lihat Pelamar</span>
            </x-ui.button>
            @if ($job->status !== JobStatus::Closed)
                <x-ui.button
                    :href="route('employer.jobs.edit', $job)"
                    :variant="$job->status === JobStatus::Rejected ? 'primary' : 'secondary'"
                >
                    <x-heroicon-o-pencil-square class="size-5 shrink-0" aria-hidden="true" />
                    <span>Ubah</span>
                </x-ui.button>
            @endif
        </div>

        @if ($job->status !== JobStatus::Closed)
            <form method="post" action="{{ route('employer.jobs.close', $job) }}">
                @csrf
                <x-ui.button type="submit" variant="danger-ghost">
                    <x-heroicon-o-lock-closed class="size-5 shrink-0" aria-hidden="true" />
                    <span>Tutup Lowongan</span>
                </x-ui.button>
            </form>
        @endif
    </div>
</article>
