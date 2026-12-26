@props([
    'skillOptionGroups',
    'selectedRequiredSkillIds',
    'selectedOptionalSkillIds',
])

<section aria-labelledby="job-skills-heading" class="rounded-xl border border-line bg-surface p-5 shadow-sm md:p-6">
    <header class="space-y-1">
        <h2 id="job-skills-heading" class="text-lg font-bold text-ink">Keahlian yang dibutuhkan</h2>
        <p class="max-w-2xl text-sm text-ink-muted">
            Tandai keahlian utama sebagai wajib. Gunakan pelengkap untuk kemampuan tambahan.
        </p>
    </header>

    @forelse ($skillOptionGroups as $category => $options)
        <div class="mt-4 grid gap-4 rounded-lg border border-line bg-surface-alt p-4 md:grid-cols-2 md:gap-6">
            <x-ui.checkbox-group
                name="required_skill_ids"
                :id-prefix="'required-'.$loop->index"
                :legend="'Wajib — '.$category"
                :options="$options"
                :selected="$selectedRequiredSkillIds"
                :columns="2"
            />
            <x-ui.checkbox-group
                name="optional_skill_ids"
                :id-prefix="'optional-'.$loop->index"
                :legend="'Pelengkap — '.$category"
                :options="$options"
                :selected="$selectedOptionalSkillIds"
                :columns="2"
            />
        </div>
    @empty
        <p class="mt-4 text-sm text-ink-muted">Daftar keahlian belum tersedia.</p>
    @endforelse
</section>
