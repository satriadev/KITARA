<x-layout.app title="Pelatihan">
    <div class="space-y-6 sm:space-y-8">
        <h1 class="sr-only">Pelatihan</h1>

        <div class="flex items-center gap-3 rounded-lg border border-info-line bg-info-surface p-4 text-info-ink">
            <x-heroicon-o-light-bulb class="size-6 shrink-0 text-brand" aria-hidden="true" />
            <p class="text-sm leading-relaxed">
                <strong class="font-bold">Tips Belajar:</strong> Pelajari modul sesuai ritme Anda. Setiap langkah dilengkapi fitur <span class="font-bold">Bacakan</span> untuk kemudahan aksesibilitas.
            </p>
        </div>

        @cannot('saveProgress', \App\Models\Training::class)
            <x-ui.alert variant="info" title="Mode baca saja">
                Akun admin dapat membaca modul pelatihan, tetapi tidak dapat menandai langkah atau menyimpan progres belajar.
            </x-ui.alert>
        @endcannot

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
