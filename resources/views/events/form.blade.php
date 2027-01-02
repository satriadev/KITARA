<x-layout.app :title="$event ? 'Ubah Acara' : 'Buat Acara'">
    <section aria-labelledby="event-form-heading" class="space-y-6">
        <header class="space-y-3">
            <a href="{{ route('events.mine') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-brand underline hover:text-brand-hover">
                <x-heroicon-o-arrow-left class="size-4" aria-hidden="true" />
                Acara saya
            </a>
            <h1 id="event-form-heading" class="text-3xl font-bold leading-tight text-ink">
                {{ $event ? 'Ubah acara' : 'Buat acara' }}
            </h1>
            <p class="max-w-2xl text-base leading-relaxed text-ink-muted">
                {{ $event
                    ? ($event->status->value === 'revision_requested'
                        ? 'Perbarui rincian acara sesuai catatan Admin, lalu kirim ulang untuk ditinjau.'
                        : 'Perbarui rincian acara Anda.')
                    : 'Lengkapi rincian acara inklusif Anda. Setelah dikirim, Admin meninjau acara sebelum tayang di halaman Acara.' }}
            </p>
        </header>

        <div class="grid gap-8 lg:grid-cols-3">
            <form
                method="post"
                enctype="multipart/form-data"
                action="{{ $event ? route('events.update', $event) : route('events.store') }}"
                class="space-y-6 lg:col-span-2"
            >
                @csrf
                @if ($event)
                    @method('put')
                @endif

                <div class="rounded-xl border border-line bg-surface p-5 sm:p-8">
                    @if ($errors->any() || ($event?->status->value === 'revision_requested' && $latestReviewNote))
                        <div class="mb-8 space-y-4">
                            @if ($errors->any())
                                <x-form.errors />
                            @endif
                            @if ($event?->status->value === 'revision_requested' && $latestReviewNote)
                                <x-ui.alert variant="warning" title="Catatan Admin">
                                    {{ $latestReviewNote }}
                                </x-ui.alert>
                            @endif
                        </div>
                    @endif

                    @if ($event?->status->value === 'approved')
                        <div class="mb-8">
                            <x-ui.alert variant="info" title="Acara sudah tayang">
                                Perubahan pada waktu, lokasi, atau nomor WhatsApp akan mengirim acara ke moderasi ulang.
                            </x-ui.alert>
                        </div>
                    @endif

                    <x-event.form-section
                        number="01"
                        title="Tentang acara"
                        description="Informasi utama yang akan dibaca calon peserta."
                        :first="true"
                    >
                        @include('events.partials.form-details')
                    </x-event.form-section>

                    <x-event.form-section
                        number="02"
                        title="Waktu dan lokasi"
                        description="Tentukan kapan dan di mana acara berlangsung."
                    >
                        @include('events.partials.form-schedule')
                    </x-event.form-section>

                    <x-event.form-section
                        number="03"
                        title="Kebutuhan acara"
                        description="Sampaikan dukungan yang dibutuhkan agar acara berjalan."
                    >
                        @include('events.partials.form-needs')
                    </x-event.form-section>

                    <x-event.form-section
                        number="04"
                        title="Kontak penyelenggara"
                        description="Dipakai calon peserta untuk menghubungi Anda."
                    >
                        @include('events.partials.form-contact')
                    </x-event.form-section>

                    <x-event.form-section
                        number="05"
                        title="Bukti pendukung"
                        description="Unggah berkas atau isi tautan sesuai jenis bukti yang dipilih."
                    >
                        @include('events.partials.form-evidence')
                    </x-event.form-section>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                    <x-ui.button :href="route('events.mine')" variant="secondary">Kembali ke acara saya</x-ui.button>
                    <x-ui.button type="submit" variant="primary">
                        {{ $event
                            ? ($event->status->value === 'revision_requested' ? 'Kirim ulang untuk moderasi' : 'Simpan perubahan')
                            : 'Kirim untuk moderasi' }}
                    </x-ui.button>
                </div>
            </form>

            <aside
                aria-labelledby="event-form-guide"
                class="order-first self-start rounded-xl border border-line bg-surface-alt p-5 lg:order-none lg:sticky lg:top-24"
            >
                <h2 id="event-form-guide" class="text-base font-bold text-ink">Yang perlu disiapkan</h2>
                <ul class="mt-4 space-y-4 text-sm leading-relaxed text-ink-muted">
                    <li>
                        <p class="font-bold text-ink">Bukti pendukung</p>
                        <p>Kartu identitas, surat pengantar, atau tautan media sosial komunitas. Berkas JPG, PNG, atau PDF maksimal 5 MB.</p>
                    </li>
                    <li class="border-t border-line pt-4">
                        <p class="font-bold text-ink">Nomor WhatsApp</p>
                        <p>Hanya ditampilkan di halaman acara setelah Anda menyetujuinya.</p>
                    </li>
                    <li class="border-t border-line pt-4">
                        <p class="font-bold text-ink">Moderasi</p>
                        <p>Admin meninjau acara sebelum tayang. KITARA tidak memproses dana.</p>
                    </li>
                </ul>
            </aside>
        </div>
    </section>
</x-layout.app>
