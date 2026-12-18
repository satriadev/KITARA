<x-layout.app title="KITARA">
    <section aria-labelledby="landing-heading" class="py-10 md:py-16">
        <div class="mx-auto max-w-3xl text-center">
            <h1 id="landing-heading" class="text-4xl font-bold tracking-tight text-ink sm:text-5xl md:text-6xl">
                Platform Kerja Inklusif
            </h1>

            <p class="mt-6 text-xl leading-relaxed text-ink-muted md:text-2xl">
                Koneksi penyandang disabilitas dengan pekerjaan dan pelatihan yang sesuai kemampuan.
            </p>

            @if (auth()->guest())
                <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                    <x-ui.button :href="route('register')" size="lg" class="w-full sm:w-auto">
                        Mulai sebagai Pelamar
                    </x-ui.button>
                    <x-ui.button :href="route('login')" variant="secondary" size="lg" class="w-full sm:w-auto">
                        Masuk
                    </x-ui.button>
                </div>
            @endif

            @if (auth()->check())
                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <span class="text-sm text-ink-muted">
                        Selamat datang, {{ auth()->user()->name }}
                    </span>
                    @if (auth()->user()->role?->value === 'applicant')
                        <x-ui.button :href="route('profile.edit')" variant="secondary">
                            Profil Saya
                        </x-ui.button>
                    @elseif (auth()->user()->role?->value === 'employer')
                        <x-ui.button :href="route('employer.jobs.index')" variant="secondary">
                            Lowongan Saya
                        </x-ui.button>
                    @elseif (auth()->user()->role?->value === 'admin')
                        <x-ui.button :href="route('admin.dashboard')" variant="secondary">
                            Dashboard
                        </x-ui.button>
                    @endif
                </div>
            @endif
        </div>

        <div class="mx-auto mt-16 max-w-5xl border-t border-line pt-10">
            <div class="grid grid-cols-2 gap-6 text-center md:grid-cols-4">
                <div>
                    <div class="text-3xl font-bold text-ink md:text-4xl">100.000+</div>
                    <div class="mt-1 text-sm text-ink-muted">Pekerjaan Diterbitkan</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-ink md:text-4xl">10.000+</div>
                    <div class="mt-1 text-sm text-ink-muted">Pelamar Terdaftar</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-ink md:text-4xl">500+</div>
                    <div class="mt-1 text-sm text-ink-muted">Lowongan Disetujui</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-ink md:text-4xl">24/7</div>
                    <div class="mt-1 text-sm text-ink-muted">Dukungan Tersedia</div>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
