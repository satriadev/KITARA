<section aria-labelledby="sg-actions">
    <h2 id="sg-actions" class="text-2xl font-bold">Tombol, kartu, modal, dan bacakan</h2>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <x-ui.button variant="primary">Primer</x-ui.button>
        <x-ui.button variant="secondary">Sekunder</x-ui.button>
        <x-ui.button variant="danger">Bahaya</x-ui.button>
        <x-ui.button variant="ghost">Ghost</x-ui.button>
        <x-ui.button variant="primary" size="lg">Primer besar</x-ui.button>
        <x-ui.button variant="primary" disabled>Nonaktif</x-ui.button>
        <x-ui.button variant="secondary" href="#sg-actions">Tombol tautan</x-ui.button>
        <x-ui.button variant="secondary" href="#sg-actions" disabled>Tautan nonaktif</x-ui.button>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <x-ui.card as="article">
            <x-slot name="header">Judul kartu</x-slot>
            Isi kartu contoh. Kartu memakai token surface dan garis line.
            <x-slot name="footer">Kaki kartu</x-slot>
        </x-ui.card>

        <x-ui.empty-state icon="magnifying-glass" title="Belum ada hasil" heading="h3">
            <p>Lowongan yang cocok akan muncul di sini setelah data tersedia.</p>
            <x-slot name="action">
                <x-ui.button variant="secondary">Muat ulang</x-ui.button>
            </x-slot>
        </x-ui.empty-state>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <x-ui.modal id="demo-modal" title="Contoh modal">
            <x-slot name="trigger">
                <x-ui.button variant="primary">Buka modal</x-ui.button>
            </x-slot>
            <p>
                Modal memakai elemen native <code>dialog</code>: fokus terperangkap oleh peramban,
                tombol Esc menutup, dan fokus kembali ke pemicu.
            </p>
        </x-ui.modal>

        <x-a11y.speak-button text="Ini contoh fitur bacakan dengan suara bahasa Indonesia." />
    </div>

    <div class="mt-6 max-w-prose">
        <p id="sg-speech-text" class="text-ink-muted">
            Paragraf ini bisa dibacakan memakai tombol berikut. Teks diambil dari elemen ini.
        </p>
        <x-a11y.speak-button target="sg-speech-text" />
    </div>
</section>
