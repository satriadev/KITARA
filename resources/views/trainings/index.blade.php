<x-layout.app title="Pelatihan">
    <div class="space-y-6 sm:space-y-8">
        <header class="overflow-hidden rounded-xl border border-line border-t-4 border-t-accent bg-brand p-6 text-on-brand shadow-sm sm:p-8">
            <div class="flex items-start gap-4">
                <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-hover text-accent sm:size-14" aria-hidden="true">
                    <x-heroicon-o-academic-cap class="size-7 sm:size-8" />
                </span>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 id="trainings-heading" class="text-2xl font-bold text-on-brand sm:text-3xl">Pelatihan</h1>
                        <span class="rounded-full bg-brand-hover px-2.5 py-0.5 text-xs font-bold text-brand-soft">Inklusif</span>
                    </div>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-brand-soft sm:text-base">
                        Modul langkah demi langkah untuk menutup kesenjangan keahlian Anda.
                        Tandai setiap langkah yang sudah selesai untuk mencatat progres Anda.
                    </p>
                </div>
            </div>
        </header>

        <div class="flex items-center gap-3 rounded-lg border border-info-line bg-info-surface p-4 text-info-ink">
            <x-heroicon-o-light-bulb class="size-6 shrink-0 text-brand" aria-hidden="true" />
            <p class="text-sm leading-relaxed">
                <strong class="font-bold">Tips Belajar:</strong> Pelajari modul sesuai ritme Anda. Setiap langkah dilengkapi fitur <span class="font-bold">Bacakan</span> untuk kemudahan aksesibilitas.
            </p>
        </div>

        <section aria-labelledby="trainings-list-heading" class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 id="trainings-list-heading" class="text-xl font-bold text-ink">
                    Daftar Modul Pelatihan
                </h2>
                <span class="text-sm font-medium text-ink-muted">
                    {{ $trainings->count() }} Modul Tersedia
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @forelse ($trainings as $training)
                    <x-training.card :training="$training" />
                @empty
                    <div class="md:col-span-2">
                        <x-ui.empty-state title="Belum ada modul pelatihan" icon="academic-cap">
                            Modul pelatihan akan muncul di sini setelah tersedia.
                        </x-ui.empty-state>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-layout.app>
