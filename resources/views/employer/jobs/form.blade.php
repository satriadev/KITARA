<x-layout.app :title="$job ? 'Ubah Lowongan' : 'Buat Lowongan'">
    <section aria-labelledby="job-form-heading" class="mx-auto max-w-xl">
        <x-ui.card>
            <x-slot:header>
                <h1 id="job-form-heading" class="text-2xl font-bold text-ink">
                    {{ $job ? 'Ubah Lowongan' : 'Buat Lowongan Baru' }}
                </h1>
            </x-slot:header>

            <form
                method="post"
                action="{{ $job ? route('employer.jobs.update', $job) : route('employer.jobs.store') }}"
                class="space-y-5"
            >
                @csrf
                @if ($job)
                    @method('put')
                @endif

                <x-form.errors />

                <x-form.field name="title" label="Judul lowongan (wajib)">
                    <x-ui.input name="title" type="text" :value="$job?->title" required />
                </x-form.field>

                <x-form.field name="description" label="Deskripsi lowongan (wajib)">
                    <x-ui.textarea name="description" :value="$job?->description" :maxlength="5000" required />
                </x-form.field>

                <x-form.field name="location" label="Lokasi (wajib)">
                    <x-ui.input name="location" type="text" :value="$job?->location" required />
                </x-form.field>

                <x-form.field name="work_type" label="Tipe kerja (wajib)">
                    <x-ui.select
                        name="work_type"
                        placeholder="— Pilih tipe kerja —"
                        :options="$workTypes"
                        :selected="$job?->work_type->value"
                        required
                    />
                </x-form.field>

                <x-form.field name="salary_note" label="Catatan gaji" hint="Opsional, contoh: Rp4.500.000 - Rp5.500.000.">
                    <x-ui.input name="salary_note" type="text" :value="$job?->salary_note" />
                </x-form.field>

                <x-form.field name="deadline_at" label="Tenggat lamaran" hint="Opsional.">
                    <x-ui.input name="deadline_at" type="date" :value="$job?->deadline_at?->format('Y-m-d')" />
                </x-form.field>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-ui.button type="submit" variant="primary">
                        {{ $job ? 'Simpan Perubahan' : 'Buat Lowongan' }}
                    </x-ui.button>
                    <a href="{{ route('employer.jobs.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
                        Kembali ke daftar lowongan
                    </a>
                </div>
            </form>
        </x-ui.card>
    </section>
</x-layout.app>
