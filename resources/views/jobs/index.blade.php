<x-layout.app title="Lowongan">
    <section aria-labelledby="jobs-heading" class="space-y-6">
        <h1 id="jobs-heading" class="text-2xl font-bold text-ink">Lowongan untuk Anda</h1>

        <x-ui.card>
            <x-form.filter-bar :action="route('jobs.index')" label="Filter lowongan">
                <x-form.field name="q" label="Kata kunci">
                    <x-ui.input name="q" type="search" :value="$filter->keyword" />
                </x-form.field>

                    <x-form.field name="work_type" label="Tipe kerja">
                    <x-ui.select
                        name="work_type"
                        placeholder="Semua tipe kerja"
                        :options="$workTypes"
                        :selected="$filter->workType?->value"
                    />
                </x-form.field>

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
                    <span>Hanya yang cocok</span>
                </label>

                <div class="w-full">
                    <x-ui.checkbox-group
                        name="accommodations"
                        legend="Akomodasi"
                        hint="Tampilkan lowongan yang menyediakan semua akomodasi terpilih."
                        :options="$accommodationOptions"
                        :selected="$filter->accommodationIds"
                    />
                </div>
            </x-form.filter-bar>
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
