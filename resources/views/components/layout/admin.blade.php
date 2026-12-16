@props([
    'title' => null,
])
<!DOCTYPE html>
<html lang="id" data-text-size="md" data-contrast="normal">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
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

        <header class="border-b border-line bg-surface">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-3 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-lg">
                    <img src="{{ asset('images/brand/logo_txt_right.svg') }}" alt="KITARA" class="h-10 w-auto">
                </a>
                <p class="font-bold text-brand">Panel Admin</p>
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

        <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col px-4 py-8 md:flex-row md:gap-8">
            <aside class="border-b border-line pb-4 md:w-56 md:border-b-0 md:border-r md:pb-0 md:pr-6">
                <nav aria-label="Administrasi" class="flex flex-wrap gap-1 md:flex-col">
                    <x-layout.admin-nav-links />
                </nav>
            </aside>

            <main id="main-content" tabindex="-1" class="flex-1 py-4 md:py-0">
                {{ $slot }}
            </main>
        </div>

        <footer class="border-t border-line">
            <div class="mx-auto w-full max-w-6xl px-4 py-4">
                <p class="text-sm text-ink-muted">KITARA &middot; Panel moderasi admin.</p>
            </div>
        </footer>
    </body>
</html>
