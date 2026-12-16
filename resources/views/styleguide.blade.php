<x-layout.app title="Styleguide" description="Katalog komponen KITARA untuk pengembangan lokal.">
    <div class="flex flex-col gap-10">
        <div>
            <h1 class="text-3xl font-bold">Styleguide KITARA</h1>
            <p class="mt-2 max-w-prose text-ink-muted">
                Katalog hidup token dan komponen. Halaman ini hanya tersedia di lingkungan lokal.
                Panel aksesibilitas ada di header: cobalah mengubah ukuran teks dan kontras tinggi.
            </p>
        </div>

        @include('styleguide.tokens')
        @include('styleguide.status')
        @include('styleguide.form')
        @include('styleguide.actions')
    </div>
</x-layout.app>
