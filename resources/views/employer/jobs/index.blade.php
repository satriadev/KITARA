<x-layout.app title="Lowongan Saya">
    <section aria-labelledby="jobs-heading" class="space-y-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-2">
                <h1 id="jobs-heading" class="text-3xl font-bold text-ink">Lowongan Saya</h1>
                <p class="max-w-prose text-ink-muted">
                    Pantau status moderasi, pelamar, dan tenggat setiap lowongan yang Anda buat.
                </p>
            </div>
            @if ($summary->total > 0)
                <x-ui.button :href="route('employer.jobs.create')" variant="primary">
                    <x-heroicon-o-plus class="size-5 shrink-0" aria-hidden="true" />
                    <span>Buat Lowongan</span>
                </x-ui.button>
            @endif
        </header>

        @if ($summary->total === 0)
            <x-ui.empty-state title="Belum ada lowongan" icon="briefcase">
                Lowongan yang Anda buat akan tampil di sini untuk dipantau status moderasi dan pelamarnya.
                <x-slot:action>
                    <x-ui.button :href="route('employer.jobs.create')" variant="primary">
                        <x-heroicon-o-plus class="size-5 shrink-0" aria-hidden="true" />
                        <span>Buat Lowongan</span>
                    </x-ui.button>
                </x-slot:action>
            </x-ui.empty-state>
        @else
            <section aria-labelledby="summary-heading" class="space-y-5">
                <h2 id="summary-heading" class="sr-only">Ringkasan lowongan</h2>
                <x-employer.job-summary :summary="$summary" />
                <x-ui.filter-tabs
                    route-name="employer.jobs.index"
                    label="Filter status lowongan"
                    :statuses="$statuses"
                    :summary="$summary"
                    :active-status="$activeStatus"
                />
            </section>

            <section aria-labelledby="jobs-list-heading" class="space-y-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="jobs-list-heading" class="text-xl font-bold text-ink">
                        {{ $activeStatus?->label() ?? 'Semua lowongan' }}
                    </h2>
                    <p role="status" class="text-sm text-ink-muted">
                        Menampilkan {{ $jobs->firstItem() ?? 0 }}–{{ $jobs->lastItem() ?? 0 }}
                        dari {{ $jobs->total() }} lowongan
                    </p>
                </div>

                @if ($jobs->isEmpty())
                    <x-ui.empty-state title="Tidak ada lowongan berstatus ini">
                        Pilih status lain untuk melihat lowongan Anda.
                        <x-slot:action>
                            <x-ui.button :href="route('employer.jobs.index')" variant="secondary">
                                Lihat semua lowongan
                            </x-ui.button>
                        </x-slot:action>
                    </x-ui.empty-state>
                @else
                    <div class="space-y-4">
                        @foreach ($jobs as $job)
                            <x-employer.job-card :job="$job" />
                        @endforeach
                    </div>
                @endif

                {{ $jobs->links() }}
            </section>
        @endif
    </section>
</x-layout.app>
