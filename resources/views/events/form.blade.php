<x-layout.app :title="$event ? 'Ubah Acara' : 'Buat Acara'">
    <section aria-labelledby="event-form-heading" class="mx-auto max-w-xl">
        <x-ui.card>
            <x-slot:header>
                <h1 id="event-form-heading" class="text-2xl font-bold text-ink">
                    {{ $event ? 'Ubah Acara' : 'Buat Acara Baru' }}
                </h1>
            </x-slot:header>

            <form
                method="post"
                enctype="multipart/form-data"
                action="{{ $event ? route('events.update', $event) : route('events.store') }}"
                class="space-y-5"
            >
                @csrf
                @if ($event)
                    @method('put')
                @endif

                <x-form.errors />

                @if ($event?->status->value === 'revision_requested' && $latestReviewNote)
                    <x-ui.alert variant="warning" title="Catatan Admin">
                        {{ $latestReviewNote }}
                    </x-ui.alert>
                @endif

                <x-form.field name="title" label="Judul acara (wajib)">
                    <x-ui.input name="title" type="text" :value="$event?->title" required />
                </x-form.field>

                <x-form.field name="description" label="Deskripsi acara (wajib)">
                    <x-ui.textarea name="description" :value="$event?->description" :maxlength="5000" required />
                </x-form.field>

                <x-form.field name="starts_at" label="Waktu mulai (wajib)">
                    <x-ui.input name="starts_at" type="datetime-local" :value="$event?->starts_at?->format('Y-m-d\TH:i')" required />
                </x-form.field>

                <div class="flex flex-col gap-1">
                    <label for="is_online" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                        <input id="is_online" type="checkbox" name="is_online" value="1" class="size-5 shrink-0 accent-brand" @checked(old('is_online', $event?->is_online) === true || old('is_online') === '1') />
                        <span>Acara daring (bila dicentang, lokasi tidak wajib)</span>
                    </label>
                </div>

                <x-form.field name="location" label="Lokasi" hint="Wajib diisi untuk acara tatap muka.">
                    <x-ui.input name="location" type="text" :value="$event?->location" />
                </x-form.field>

                <x-ui.checkbox-group
                    name="needs_types"
                    legend="Jenis Kebutuhan"
                    hint="Centang kebutuhan acara: relawan, barang, dan/atau dana."
                    :options="$needTypeOptions"
                    :selected="$selectedNeedTypes"
                    required
                />

                <x-form.field name="needs_notes" label="Keterangan kebutuhan (wajib)">
                    <x-ui.textarea name="needs_notes" :value="$event?->needs['notes'] ?? ''" :maxlength="1000" required />
                </x-form.field>

                <x-form.field name="fund_plan" label="Rencana penggunaan dana" hint="Wajib diisi bila kebutuhan mencakup dana. KITARA tidak memproses dana; rencana ini ditujukan bagi calon kontributor.">
                    <x-ui.textarea name="fund_plan" :value="$event?->fund_plan" :rows="3" :maxlength="1000" />
                </x-form.field>

                <x-form.field name="organizer_name" label="Nama penyelenggara atau komunitas (wajib)">
                    <x-ui.input name="organizer_name" type="text" :value="$event?->organizer_name" required />
                </x-form.field>

                <x-form.field name="city" label="Kota (wajib)">
                    <x-ui.input name="city" type="text" :value="$event?->city" required />
                </x-form.field>

                <x-form.field name="whatsapp_number" label="Nomor WhatsApp (wajib)" hint="Contoh: 6281234567890. Ditampilkan hanya bila Anda menyetujui persetujuan di bawah.">
                    <x-ui.input name="whatsapp_number" type="tel" :value="$event?->whatsapp_number" required />
                </x-form.field>

                <div class="flex flex-col gap-1">
                    <label for="contact_consent" class="flex min-h-11 cursor-pointer items-center gap-2 text-ink">
                        <input id="contact_consent" type="checkbox" name="contact_consent" value="1" class="size-5 shrink-0 accent-brand" required @checked(old('contact_consent', $event?->contact_consent) === true || old('contact_consent') === '1') />
                        <span>Saya menyetujui nomor WhatsApp saya ditayangkan pada acara ini (wajib)</span>
                    </label>
                </div>

                <x-form.field name="evidence_type" label="Jenis bukti pendukung (wajib)">
                    <x-ui.select
                        name="evidence_type"
                        placeholder="— Pilih jenis bukti —"
                        :options="$evidenceTypeOptions"
                        :selected="$event?->evidence_type->value"
                        required
                    />
                </x-form.field>

                <x-form.field name="evidence_url" label="Tautan media sosial komunitas" hint="Wajib diisi bila jenis bukti adalah tautan media sosial.">
                    <x-ui.input name="evidence_url" type="url" :value="$event?->evidence_url" placeholder="https://…" />
                </x-form.field>

                <x-form.field
                    name="evidence_file"
                    label="Berkas bukti pendukung"
                    hint="JPG, PNG, atau PDF, maksimal 5 MB. {{ $event ? 'Biarkan kosong bila bukti tetap sama.' : 'Wajib diunggah bila jenis bukti bukan tautan media sosial.' }}"
                >
                    <x-ui.input name="evidence_file" type="file" accept=".jpg,.jpeg,.png,.pdf" />
                </x-form.field>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-ui.button type="submit" variant="primary">
                        {{ $event ? 'Kirim Ulang untuk Moderasi' : 'Buat Acara' }}
                    </x-ui.button>
                    <a href="{{ route('events.mine') }}" class="font-bold text-brand underline hover:text-brand-hover">
                        Kembali ke acara saya
                    </a>
                </div>
            </form>
        </x-ui.card>
    </section>
</x-layout.app>
