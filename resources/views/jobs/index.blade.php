<x-layout.app title="Lowongan">
    <section aria-labelledby="jobs-heading" class="space-y-6">
        <header>
            <h1 id="jobs-heading" class="text-3xl font-bold text-ink">Lowongan untuk Anda</h1>
            <p class="mt-2 text-ink-muted">
                Temukan pekerjaan yang sesuai dengan keahlian dan kebutuhan akomodasi Anda.
            </p>
        </header>

        <form
            method="get"
            action="{{ route('jobs.index') }}"
            role="search"
            aria-label="Cari dan filter lowongan"
            class="space-y-5"
        >
            <div class="flex flex-col gap-3 sm:flex-row">
                <label for="q" class="sr-only">Cari nama lowongan atau kata kunci</label>
                <x-ui.input
                    name="q"
                    type="search"
                    :value="$filter->keyword"
                    placeholder="Cari nama lowongan atau kata kunci..."
                    class="min-h-12 flex-1"
                />
                <x-ui.button type="submit" variant="primary" size="lg">
                    <x-heroicon-o-magnifying-glass class="size-5" aria-hidden="true" />
                    Cari Lowongan
                </x-ui.button>
            </div>

            <div class="grid items-start gap-5 lg:grid-cols-[19rem_minmax(0,1fr)]">
                <aside aria-labelledby="job-filters-heading">
                    <x-ui.card>
                        <x-slot:header>
                            <div class="flex items-center justify-between gap-3">
                                <h2 id="job-filters-heading" class="text-lg font-bold text-ink">
                                    Filter Lowongan
                                </h2>
                                <a href="{{ route('jobs.index') }}" class="font-bold text-brand underline">
                                    Reset
                                </a>
                            </div>
                        </x-slot:header>

                        <div class="space-y-5">
                            <x-ui.checkbox-group
                                name="accommodations"
                                legend="Aksesibilitas Khusus"
                                :options="$accommodationOptions"
                                :selected="$filter->accommodationIds"
                            />

                            <x-form.field name="work_type" label="Tipe Pekerjaan">
                                <x-ui.select
                                    name="work_type"
                                    placeholder="Semua tipe pekerjaan"
                                    :options="$workTypes"
                                    :selected="$filter->workType?->value"
                                />
                            </x-form.field>

                            <div class="border-t border-line pt-4">
                                <input type="hidden" name="only_matched" value="0">
                                <label for="only_matched" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                                    <input
                                        id="only_matched"
                                        type="checkbox"
                                        name="only_matched"
                                        value="1"
                                        class="size-5 shrink-0 accent-brand"
                                        @checked($filter->matchScope->value === 'matched')
                                    />
                                    <span>Hanya tampilkan lowongan yang cocok</span>
                                </label>
                            </div>

                            <x-ui.button type="submit" variant="secondary" class="w-full">
                                Terapkan Filter
                            </x-ui.button>
                        </div>
                    </x-ui.card>
                </aside>

                <div class="space-y-4">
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
                                    <x-ui.button :href="route('profile.edit')" variant="primary">
                                        Lengkapi Checklist
                                    </x-ui.button>
                                </x-slot:action>
                            </x-ui.empty-state>
                        @else
                            <x-ui.empty-state title="Tidak ada lowongan yang cocok">
                                Coba ubah kata kunci, tipe pekerjaan, atau akomodasi pada filter di samping.
                            </x-ui.empty-state>
                        @endif
                    @endforelse

                    {{ $scoredJobs->links() }}
                </div>
            </div>
        </form>
    </section>
</x-layout.app>
