@props([
    'title' => null,
    'description' => null,
])
<!DOCTYPE html>
<html lang="id" data-text-size="md" data-contrast="normal">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @if ($description)
            <meta name="description" content="{{ $description }}">
        @endif
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <title>{{ $title ? $title.' — KITARA' : 'KITARA' }}</title>

        <script>
            (() => {
                try {
                    const size = localStorage.getItem('kitara-text-size');
                    if (['md', 'lg', 'xl'].includes(size)) {
                        document.documentElement.dataset.textSize = size;
                    }
                    if (localStorage.getItem('kitara-contrast') === 'high') {
                        document.documentElement.dataset.contrast = 'high';
                    }
                } catch {
                    // Preferences are optional; defaults already set above.
                }
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body {{ $attributes->merge(['class' => 'flex min-h-screen flex-col bg-surface font-sans text-ink antialiased']) }}>
        <x-a11y.skip-link />

        <header x-data="dropdown" class="border-b border-line bg-surface">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-3 px-4">
                <a href="{{ url('/') }}" class="flex min-h-11 items-center gap-2 rounded-lg">
                    <img src="{{ asset('images/brand/logo.svg') }}" alt="" class="h-10 w-10">
                    <span class="text-xl font-bold text-brand">KITARA</span>
                </a>

                <nav aria-label="Utama" class="hidden items-center gap-1 md:flex">
                    <a
                        href="{{ url('/') }}"
                        @if (request()->is('/')) aria-current="page" @endif
                        class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->is('/') ? 'bg-brand-soft text-brand' : '' }}"
                    >Beranda</a>
                    @if (app()->isLocal())
                        <a
                            href="{{ url('/styleguide') }}"
                            @if (request()->is('styleguide')) aria-current="page" @endif
                            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->is('styleguide') ? 'bg-brand-soft text-brand' : '' }}"
                        >Styleguide</a>
                    @endif
                </nav>

                <div class="flex items-center gap-2">
                    <x-a11y.panel />

                    <button
                        type="button"
                        @click="toggle()"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav"
                        :aria-label="open ? 'Tutup menu' : 'Buka menu'"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-line-strong bg-surface text-ink hover:bg-brand-soft md:hidden"
                    >
                        <x-heroicon-o-bars-3 x-show="!open" class="size-6" />
                        <x-heroicon-o-x-mark x-show="open" x-cloak class="size-6" />
                    </button>
                </div>
            </div>

            <div id="mobile-nav" x-show="open" x-cloak @keydown.escape.window="close()" class="border-t border-line px-4 py-2 md:hidden">
                <nav aria-label="Navigasi seluler" class="flex flex-col">
                    <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft">Beranda</a>
                    @if (app()->isLocal())
                        <a href="{{ url('/styleguide') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft">Styleguide</a>
                    @endif
                </nav>
            </div>
        </header>

        @if (session('success') || session('status') || session('error') || session('warning'))
            <div class="mx-auto w-full max-w-6xl space-y-3 px-4 pt-4">
                @if (session('success'))
                    <x-ui.alert variant="success" title="Berhasil">{{ session('success') }}</x-ui.alert>
                @endif
                @if (session('status'))
                    <x-ui.alert variant="success" title="Berhasil">{{ session('status') }}</x-ui.alert>
                @endif
                @if (session('warning'))
                    <x-ui.alert variant="warning" title="Perhatian">{{ session('warning') }}</x-ui.alert>
                @endif
                @if (session('error'))
                    <x-ui.alert variant="danger" title="Terjadi kesalahan">{{ session('error') }}</x-ui.alert>
                @endif
            </div>
        @endif

        <main id="main-content" tabindex="-1" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
            {{ $slot }}
        </main>

        <footer data-surface="brand" class="bg-neutral-900 text-white">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-4 py-8">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/brand/logo.svg') }}" alt="" class="h-8 w-8">
                    <span class="text-lg font-bold">KITARA</span>
                </div>
                <p class="text-sm text-neutral-200">
                    Platform kerja inklusif untuk penyandang disabilitas.
                </p>
                <p class="text-sm text-neutral-200">
                    &copy; {{ now()->year }} KITARA. KITARA tidak memproses dana.
                </p>
            </div>
        </footer>
    </body>
</html>
