<x-layout.app title="Lowongan">
    <section aria-labelledby="jobs-heading" class="space-y-6">
        <header>
            <h1 id="jobs-heading" class="text-3xl font-bold text-ink">Lowongan untuk Anda</h1>
            <p class="mt-2 text-ink-muted">
                Temukan pekerjaan yang sesuai dengan keahlian dan kebutuhan akomodasi Anda.
            </p>
        </header>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            <x-job.filter-sidebar
                :action="route('jobs.index')"
                :filter="$filter"
                :work-types="$workTypes"
                :skill-options="$skillOptions"
                :accommodation-options="$accommodationOptions"
                class="lg:col-span-3"
            />

            <div class="min-w-0 space-y-6 lg:col-span-9">
                <x-ui.card>
                    <x-job.search-form
                        :action="route('jobs.index')"
                        :filter="$filter"
                        :work-types="$workTypes"
                        :skill-options="$skillOptions"
                        :accommodation-options="$accommodationOptions"
                    />
                </x-ui.card>

                <p role="status" class="rounded-lg border border-line bg-surface-alt px-4 py-3 text-sm text-ink">
                    Menampilkan {{ $scoredJobs->firstItem() ?? 0 }}–{{ $scoredJobs->lastItem() ?? 0 }}
                    dari {{ $scoredJobs->total() }} lowongan kerja inklusif.
                    Rekomendasi diurutkan berdasarkan kecocokan keahlian.
                </p>

                @forelse ($scoredJobs as $scoredJob)
                    <x-job.card :scored-job="$scoredJob" />
                @empty
                    @if (! $hasChecklist)
                        <x-ui.empty-state title="Checklist keahlian belum diisi">
                            Lengkapi profil dan pilih keahlian agar lowongan dapat dihitung kecocokannya.
                            <x-slot:action>
                                <x-ui.button :href="route('profile.edit')" variant="primary">Lengkapi Checklist</x-ui.button>
                            </x-slot:action>
                        </x-ui.empty-state>
                    @else
                        <x-ui.empty-state title="Tidak ada lowongan yang cocok">
                            Coba ubah kata kunci, tipe kerja, atau akomodasi pada filter.
                        </x-ui.empty-state>
                    @endif
                @endforelse

                {{ $scoredJobs->links() }}
            </div>
        </div>
    </section>
</x-layout.app>
