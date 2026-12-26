@props([
    'application',
])

<article {{ $attributes->merge(['class' => 'rounded-xl border border-line bg-surface shadow-sm']) }}>
    <div class="flex flex-wrap items-start justify-between gap-4 p-5 md:p-6">
        <div class="flex min-w-0 items-start gap-4">
            <span
                aria-hidden="true"
                class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl border border-line bg-brand-soft text-base font-bold text-brand"
            >{{ mb_strtoupper(mb_substr(trim($application->job->employer->name), 0, 2)) }}</span>

            <div class="min-w-0 space-y-1.5">
                <p class="text-sm text-ink-muted">{{ $application->job->employer->name }}</p>
                <h3 class="text-xl font-bold leading-snug text-ink">
                    <a
                        href="{{ route('jobs.show', $application->job) }}"
                        class="underline-offset-4 transition-colors hover:text-brand hover:underline"
                    >{{ $application->job->title }}</a>
                </h3>
                <ul class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-ink-muted" aria-label="Ringkasan lowongan">
                    <li class="inline-flex items-center gap-1.5">
                        <x-heroicon-o-map-pin class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ $application->job->location }}</span>
                    </li>
                    <li class="inline-flex items-center gap-1.5">
                        <x-heroicon-o-briefcase class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ $application->job->work_type->label() }}</span>
                    </li>
                    @if ($application->job->salary_note)
                        <li class="inline-flex items-center gap-1.5">
                            <x-heroicon-o-banknotes class="size-4 shrink-0" aria-hidden="true" />
                            <span>{{ $application->job->salary_note }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <x-ui.badge :variant="$application->status->badgeVariant()">
            <x-dynamic-component
                :component="'heroicon-o-'.$application->status->icon()"
                class="size-4 shrink-0"
                aria-hidden="true"
            />
            <span>{{ $application->status->label() }}</span>
        </x-ui.badge>
    </div>

    <div class="border-t border-line px-5 py-4 md:px-6">
        <x-application.status-rail :status="$application->status" />
    </div>

    <div class="flex flex-wrap items-end justify-between gap-4 rounded-b-xl border-t border-line bg-surface-alt px-5 py-4 md:px-6">
        <div class="min-w-0 flex-1 space-y-3">
            @if ($application->message)
                <div class="max-w-prose space-y-1">
                    <p class="text-sm font-bold text-ink">Pesan lamaran Anda</p>
                    <p class="text-ink">{{ $application->message }}</p>
                </div>
            @endif

            <dl class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <x-application.meta-item icon="paper-airplane" label="Dikirim">
                    {{ $application->created_at->translatedFormat('d M Y') }}
                </x-application.meta-item>
                @if ($application->job->deadline_at)
                    <x-application.meta-item icon="calendar-days" label="Tenggat">
                        {{ $application->job->deadline_at->translatedFormat('d M Y') }}
                    </x-application.meta-item>
                @endif
                @if ($application->job->status->value !== 'approved')
                    <x-application.meta-item icon="lock-closed" label="Lowongan">
                        {{ $application->job->status->label() }}
                    </x-application.meta-item>
                @endif
            </dl>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <x-ui.button :href="route('jobs.show', $application->job)" variant="secondary">
                <span>Lihat Lowongan</span>
                <x-heroicon-o-arrow-right class="size-5 shrink-0" aria-hidden="true" />
            </x-ui.button>
            <x-a11y.speak-button
                :text="'Lamaran untuk '.$application->job->title.' di '.$application->job->employer->name.', status '.$application->status->label().', dikirim '.$application->created_at->translatedFormat('d M Y').'.'"
            />
        </div>
    </div>
</article>
