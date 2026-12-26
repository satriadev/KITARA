@props([
    'job' => null,
    'workTypes',
])

<section aria-labelledby="job-details-heading" class="rounded-xl border border-line bg-surface p-5 shadow-sm md:p-6">
    <header class="space-y-1">
        <h2 id="job-details-heading" class="text-lg font-bold text-ink">Informasi lowongan</h2>
        <p class="max-w-2xl text-sm text-ink-muted">
            Tuliskan informasi yang akan dibaca kandidat saat mencari lowongan.
        </p>
    </header>

    <div class="mt-5 grid gap-x-6 gap-y-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <x-form.field name="title" label="Judul lowongan (wajib)">
                <x-ui.input
                    name="title"
                    type="text"
                    :value="$job?->title"
                    placeholder="Contoh: Staf administrasi"
                    required
                />
            </x-form.field>
        </div>

        <div class="md:col-span-2">
            <x-form.field name="description" label="Deskripsi lowongan (wajib)">
                <x-ui.textarea
                    name="description"
                    :value="$job?->description"
                    :rows="3"
                    :maxlength="5000"
                    placeholder="Jelaskan tugas, kualifikasi, dan cara kerja sehari-hari"
                    required
                />
            </x-form.field>
        </div>

        <x-form.field name="location" label="Lokasi (wajib)">
            <x-ui.input
                name="location"
                type="text"
                :value="$job?->location"
                placeholder="Contoh: Bandung, Jawa Barat"
                required
            />
        </x-form.field>

        <x-form.field name="work_type" label="Tipe kerja (wajib)">
            <x-ui.select
                name="work_type"
                placeholder="Pilih tipe kerja"
                :options="$workTypes"
                :selected="$job?->work_type->value"
                required
            />
        </x-form.field>

        <x-form.field name="salary_note" label="Catatan gaji">
            <x-ui.input
                name="salary_note"
                type="text"
                :value="$job?->salary_note"
                placeholder="Contoh: Rp4.500.000–Rp5.500.000 per bulan"
            />
        </x-form.field>

        <x-form.field name="deadline_at" label="Tenggat lamaran (opsional)" hint="Pilih tanggal melalui kalender.">
            <x-ui.input
                name="deadline_at"
                type="date"
                :value="$job?->deadline_at?->format('Y-m-d')"
            />
        </x-form.field>
    </div>
</section>
