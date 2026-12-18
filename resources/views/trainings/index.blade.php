<x-layout.app title="Pelatihan">
    <section aria-labelledby="trainings-heading" class="space-y-6">
        <div>
            <h1 id="trainings-heading" class="text-2xl font-bold text-ink">Pelatihan</h1>
            <p class="mt-2 max-w-prose text-ink-muted">
                Modul langkah demi langkah untuk menutup kesenjangan keahlian Anda.
                Tandai setiap langkah yang sudah selesai untuk mencatat progres Anda.
            </p>
        </div>

        @forelse ($trainings as $training)
            <x-training.card :training="$training" />
        @empty
            <x-ui.empty-state title="Belum ada modul pelatihan" icon="academic-cap">
                Modul pelatihan akan muncul di sini setelah tersedia.
            </x-ui.empty-state>
        @endforelse
    </section>
</x-layout.app>
