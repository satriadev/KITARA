@props([
    'title' => null,
    'description' => null,
    'fluid' => false,
])
<!DOCTYPE html>
<html lang="id" data-text-size="md" data-contrast="normal">
    <x-layout.head :title="$title" :description="$description" />
    <body {{ $attributes->merge(['class' => 'flex min-h-screen flex-col bg-surface font-sans text-ink antialiased']) }}>
        <x-a11y.skip-link />

        <header x-data="dropdown" class="sticky top-0 z-40 border-b border-line bg-surface">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-3 px-4">
                <a href="{{ url('/') }}" class="flex min-h-11 shrink-0 items-center rounded-lg">
                    <x-brand.logo variant="right" alt="KITARA" class="h-10 w-auto" />
                </a>

                <nav aria-label="Utama" class="hidden flex-1 items-center justify-center gap-1 md:flex">
                    <x-layout.nav-links />
                </nav>

                <div class="flex shrink-0 items-center gap-2">
                    @if (in_array(auth()->user()?->role->value, ['general', 'employer', 'admin'], true))
                        <x-layout.account-menu class="hidden md:block" />
                    @endif

                    <x-a11y.panel />

                    @guest
                        <a
                            href="{{ route('login') }}"
                            @if (request()->routeIs('login')) aria-current="page" @endif
                            class="hidden min-h-11 items-center gap-2 rounded-lg bg-brand px-3 font-bold text-on-brand hover:bg-brand-hover md:inline-flex"
                        >
                            <x-heroicon-o-arrow-right-on-rectangle class="size-5 shrink-0" aria-hidden="true" />
                            Masuk
                        </a>
                    @endguest

                    @if (auth()->user()?->role->value === 'applicant')
                        <x-layout.logout-button class="hidden md:block" />
                    @endif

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
                    <x-layout.nav-links :mobile="true" />
                </nav>
            </div>
        </header>

        <x-layout.flash-messages />

        <main id="main-content" tabindex="-1" class="{{ $fluid ? 'w-full flex-1' : 'mx-auto w-full max-w-6xl flex-1 px-4 py-8' }}">
            {{ $slot }}
        </main>

        <footer data-surface="brand" class="bg-neutral-900 text-white">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-4 py-8">
                <div class="flex items-center gap-2">
                    <x-brand.logo variant="white" alt="" class="h-8 w-auto" />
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
        @stack('scripts')
    </body>
</html>
