@props([
    'title' => null,
])
<!DOCTYPE html>
<html lang="id" data-text-size="md" data-contrast="normal">
    <x-layout.head :title="$title" />
    <body {{ $attributes->merge(['class' => 'flex min-h-screen flex-col bg-surface font-sans text-ink antialiased']) }}>
        <x-a11y.skip-link />

        <header class="border-b border-line bg-surface">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-3 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-lg">
                    <x-brand.logo variant="right" alt="KITARA" class="h-10 w-auto" />
                </a>
                <div class="flex items-center gap-2">
                    <p class="font-bold text-brand">Panel Admin</p>
                    <x-a11y.panel />
                </div>
            </div>
        </header>

        <x-layout.flash-messages />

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
