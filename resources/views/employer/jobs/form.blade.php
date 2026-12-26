<x-layout.app :title="$job ? 'Ubah Lowongan' : 'Buat Lowongan'">
    <section aria-labelledby="job-form-heading" class="mx-auto max-w-5xl space-y-6">
        <header class="space-y-3">
            <nav aria-label="Jejak navigasi">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                    <li>
                        <a href="{{ route('employer.jobs.index') }}" class="font-bold text-brand underline-offset-4 hover:underline">
                            Lowongan Saya
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page">{{ $job ? 'Ubah lowongan' : 'Buat lowongan' }}</li>
                </ol>
            </nav>

            <div class="flex flex-wrap items-center gap-3">
                <h1 id="job-form-heading" class="text-3xl font-bold leading-tight text-ink">
                    {{ $job ? 'Ubah lowongan' : 'Buat lowongan' }}
                </h1>
                @if ($job)
                    <x-ui.badge :variant="$job->status->badgeVariant()">
                        <x-dynamic-component :component="'heroicon-o-'.$job->status->icon()" class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ $job->status->label() }}</span>
                    </x-ui.badge>
                @endif
            </div>

            <p class="max-w-2xl text-base leading-relaxed text-ink-muted">
                Lengkapi informasi pekerjaan, keahlian, dan dukungan yang tersedia bagi kandidat.
            </p>
        </header>

        <x-employer.job-form.notice :job="$job" />

        <form
            method="post"
            action="{{ $job ? route('employer.jobs.update', $job) : route('employer.jobs.store') }}"
            class="space-y-6"
        >
            @csrf
            @if ($job)
                @method('put')
            @endif

            <x-form.errors />

            <x-employer.job-form.details :job="$job" :work-types="$workTypes" />

            <x-employer.job-form.skills
                :skill-option-groups="$skillOptionGroups"
                :selected-required-skill-ids="$selectedRequiredSkillIds"
                :selected-optional-skill-ids="$selectedOptionalSkillIds"
            />

            <x-employer.job-form.accommodations
                :options="$accommodationOptions"
                :selected="$selectedAccommodationIds"
            />

            <div class="sticky bottom-4 z-10 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-surface p-4 shadow-sm">
                <x-ui.button type="submit" variant="primary">
                    {{ $job ? 'Simpan perubahan' : 'Buat lowongan' }}
                </x-ui.button>
                <x-ui.button :href="route('employer.jobs.index')" variant="secondary">
                    Kembali ke daftar lowongan
                </x-ui.button>
            </div>
        </form>
    </section>
</x-layout.app>
