@props([
    'title' => null,
])
<!DOCTYPE html>
<html lang="id" data-text-size="md" data-contrast="normal">
    <x-layout.head :title="$title" />
    <body {{ $attributes->merge(['class' => 'flex min-h-screen flex-col bg-surface font-sans text-ink antialiased md:flex-row']) }}>
        <x-a11y.skip-link />
        <div class="fixed bottom-4 right-4 z-40 md:bottom-auto md:right-8 md:top-4">
            <x-a11y.panel />
        </div>

        <aside class="border-b border-line bg-surface px-4 py-4 md:sticky md:top-0 md:flex md:h-screen md:w-64 md:shrink-0 md:flex-col md:overflow-y-auto md:border-b-0 md:border-r md:px-5 md:py-6">
            <header class="flex items-center justify-between gap-3 md:flex-col md:items-center md:gap-1 md:text-center">
                <a href="{{ url('/') }}" aria-label="KITARA - Kembali ke beranda" class="flex min-h-11 items-center justify-center rounded-lg">
                    <x-brand.logo variant="right" alt="KITARA" class="h-10 w-auto" />
                </a>
                <p class="text-xs font-semibold text-ink-muted">Panel Admin</p>
            </header>

            <nav aria-label="Administrasi" class="mt-4 flex flex-wrap gap-1 md:mt-6 md:flex-col">
                <x-layout.admin-nav-links />
            </nav>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4 md:mt-auto md:flex-col md:items-stretch">
                <x-layout.logout-button full />
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <x-layout.flash-messages />

            <main id="main-content" tabindex="-1" class="mx-auto w-full max-w-5xl flex-1 px-4 py-6 md:px-8 md:py-8">
                {{ $slot }}
            </main>

            <footer class="border-t border-line">
                <div class="mx-auto w-full max-w-5xl px-4 py-4 md:px-8">
                    <p class="text-sm text-ink-muted">KITARA &middot; Panel moderasi admin.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
