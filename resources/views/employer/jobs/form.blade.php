<x-layout.app :title="$job ? 'Ubah Lowongan' : 'Buat Lowongan'">
    <section aria-labelledby="job-form-heading" class="mx-auto max-w-5xl space-y-5">
        <header class="space-y-2">
            <h1 id="job-form-heading" class="text-3xl font-bold leading-tight text-ink">
                {{ $job ? 'Ubah lowongan' : 'Buat lowongan' }}
            </h1>
            <p class="max-w-2xl text-base leading-relaxed text-ink-muted">
                Lengkapi informasi pekerjaan, keahlian, dan dukungan yang tersedia bagi kandidat.
            </p>
        </header>

        <x-ui.card>
            <form
                method="post"
                action="{{ $job ? route('employer.jobs.update', $job) : route('employer.jobs.store') }}"
                class="space-y-7"
            >
                @csrf
                @if ($job)
                    @method('put')
                @endif

                <x-form.errors />

                <section aria-labelledby="job-details-heading">
                    <h2 id="job-details-heading" class="text-lg font-bold text-ink">Informasi lowongan</h2>
                    <div class="mt-4 grid gap-x-6 gap-y-4 md:grid-cols-2">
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

                <section aria-labelledby="job-skills-heading" class="border-t border-line pt-6">
                    <h2 id="job-skills-heading" class="text-lg font-bold text-ink">Keahlian yang dibutuhkan</h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        Tandai keahlian utama sebagai wajib. Gunakan pelengkap untuk kemampuan tambahan.
                    </p>

                    @forelse ($skillOptionGroups as $category => $options)
                        <div class="mt-5 grid gap-4 md:grid-cols-2">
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

                <section aria-labelledby="job-accommodations-heading" class="border-t border-line pt-6">
                    <h2 id="job-accommodations-heading" class="text-lg font-bold text-ink">
                        Akomodasi yang disediakan
                    </h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        Pilih dukungan yang disiapkan perusahaan untuk menjalankan pekerjaan ini.
                    </p>
                    <x-ui.checkbox-group
                        name="accommodation_ids"
                        legend="Dukungan untuk kandidat"
                        :options="$accommodationOptions"
                        :selected="$selectedAccommodationIds"
                        :columns="3"
                        class="mt-3"
                    />
                </section>

                <div class="flex flex-wrap items-center gap-3 border-t border-line pt-6">
                    <x-ui.button type="submit" variant="primary">
                        {{ $job ? 'Simpan perubahan' : 'Buat lowongan' }}
                    </x-ui.button>
                    <a href="{{ route('employer.jobs.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
                        Kembali ke daftar lowongan
                    </a>
                </div>
            </form>
        </x-ui.card>
    </section>
</x-layout.app>
