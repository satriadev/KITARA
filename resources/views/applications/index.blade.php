<x-layout.app title="Lamaran Saya">
    <section aria-labelledby="applications-heading" class="space-y-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-2">
                <h1 id="applications-heading" class="text-3xl font-bold text-ink">Lamaran Saya</h1>
                <p class="max-w-prose text-ink-muted">
                    Pantau setiap lamaran yang sudah Anda kirim, dari status dikirim sampai keputusan pemberi kerja.
                </p>
            </div>
            @if ($summary->total > 0)
                <x-ui.button :href="route('jobs.index')" variant="secondary">
                    <x-heroicon-o-magnifying-glass class="size-5 shrink-0" aria-hidden="true" />
                    <span>Cari Lowongan</span>
                </x-ui.button>
            @endif
        </header>

        @if ($summary->total === 0)
            <x-ui.empty-state title="Belum ada lamaran" icon="document-text">
                Temukan lowongan yang sesuai dengan keahlian dan kebutuhan akomodasi Anda, lalu kirim lamaran pertama.
                <x-slot:action>
                    <x-ui.button :href="route('jobs.index')" variant="primary">Cari Lowongan</x-ui.button>
                </x-slot:action>
            </x-ui.empty-state>
        @else
            <section aria-labelledby="summary-heading" class="space-y-4">
                <h2 id="summary-heading" class="sr-only">Ringkasan lamaran</h2>
                <x-application.summary :summary="$summary" />
                <x-ui.filter-tabs
                    route-name="applications.index"
                    label="Filter status lamaran"
                    :statuses="$statuses"
                    :summary="$summary"
                    :active-status="$activeStatus"
                />
            </section>

            <section aria-labelledby="applications-list-heading" class="space-y-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="applications-list-heading" class="text-xl font-bold text-ink">
                        {{ $activeStatus?->label() ?? 'Semua lamaran' }}
                    </h2>
                    <p role="status" class="text-sm text-ink-muted">
                        Menampilkan {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }}
                        dari {{ $applications->total() }} lamaran
                    </p>
                </div>

                @if ($applications->isEmpty())
                    <x-ui.empty-state title="Belum ada lamaran berstatus ini">
                        Coba pilih status lain untuk melihat lamaran Anda.
                        <x-slot:action>
                            <x-ui.button :href="route('applications.index')" variant="secondary">
                                Lihat semua lamaran
                            </x-ui.button>
                        </x-slot:action>
                    </x-ui.empty-state>
                @else
                    <div class="space-y-4">
                        @foreach ($applications as $application)
                            <x-application.card :application="$application" />
                        @endforeach
                    </div>
                @endif

                {{ $applications->links() }}
            </section>
        @endif
    </section>
</x-layout.app>
