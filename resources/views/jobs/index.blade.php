<x-layout.app title="Lowongan">
    <section aria-labelledby="jobs-heading" class="space-y-6">
        <h1 id="jobs-heading" class="text-2xl font-bold text-ink">Lowongan untuk Anda</h1>

        <x-ui.card>
            <x-job.search-form
                :action="route('jobs.index')"
                :filter="$filter"
                :work-types="$workTypes"
                :skill-options="$skillOptions"
                :accommodation-options="$accommodationOptions"
            />
        </x-ui.card>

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
                    Coba ubah kata kunci, tipe kerja, atau akomodasi pada filter di atas.
                </x-ui.empty-state>
            @endif
        @endforelse

        {{ $scoredJobs->links() }}
    </section>
</x-layout.app>
