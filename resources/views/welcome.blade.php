<x-layout.app title="KITARA">
    <section aria-labelledby="landing-heading" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-surface">
        <!-- Hero Background -->
        <div class="absolute inset-0 -z-10">
            <img src="{{ asset('images/brand/logo_txt_down.svg') }}" alt="KITARA" class="hidden w-full h-auto object-contain md:block">
            <svg class="absolute inset-0 pointer-events-none opacity-5">
                <use href="#logo-path"/>
            </svg>
        </div>

        <div relative z-10 max-w-4xl w-full px-4 py-12 text-center">
            <h1 id="landing-heading" class="text-5xl md:text-6xl font-bold text-ink tracking-tight">
                Platform Kerja Inklusif
            </h1>

            <p class="mt-6 text-2xl md:text-3xl text-ink-muted leading-relaxed">
                Koneksi penyandang disabilitas dengan pekerjaan dan pelatihan yang sesuai kemampuan.
            </p>

            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                @if (auth()->guest())
                    <div>
                        <x-ui.button :href="route('register')" variant="primary" class="px-8 py-3 text-lg font-bold">
                            Mulai sebagai Pelamar
                        </x-ui.button>
                    </div>
                    <div class="hidden sm:block">
                        <x-ui.button :href="route('login')" variant="secondary" class="px-8 py-3 text-lg font-bold">
                            Masuk
                        </x-ui.button>
                    </div>
                @endif

                @if (auth()->check())
                    <div class="flex items-center gap-2">
                        <span class="text-ink-muted text-sm">
                            Selamat datang, {{ auth()->user()->name }}
                        </span>
                        @if (auth()->user()->role?->value === 'applicant')
                            <x-ui.button :href="route('profile.edit')" variant="outline" class="px-4 py-2 text-sm font-medium">
                                Profil Saya
                            </x-ui.button>
                        @elseif (auth()->user()->role?->value === 'employer')
                            <x-ui.button :href="route('employer.jobs.index')" variant="outline" class="px-4 py-2 text-sm font-medium">
                                Lowongan Saya
                            </x-ui.button>
                        @elseif (auth()->user()->role?->value === 'admin')
                            <x-ui.button :href="route('admin.dashboard')" variant="outline" class="px-4 py-2 text-sm font-medium">
                                Dashboard
                            </x-ui.button>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Stats Section -->
        <div class="absolute bottom-0 left-0 right-0 px-4 py-12 bg-surface/80 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-ink">100.000+</div>
                    <div class="text-sm text-ink-muted">Pekerjaan Diterbitkan</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-ink">10.000+</div>
                    <div class="text-sm text-ink-muted">Pelamar Terdaftar</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-ink">500+</div>
                    <div class="text-sm text-ink-muted">Lowongan Disetujui</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-bold text-ink">24/7</div>
                    <div class="text-sm text-ink-muted">Dukungan Tersedia</div>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
