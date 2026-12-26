<section aria-labelledby="hero-heading" class="border-b border-line">
    <div class="mx-auto grid w-full max-w-6xl items-center gap-12 px-4 py-12 md:py-16 lg:grid-cols-12 lg:gap-10 lg:py-20">
        <div class="flex flex-col items-start lg:col-span-6">
            <h1 id="hero-heading" class="text-3xl font-bold leading-[1.1] tracking-tight text-ink sm:text-4xl lg:text-5xl">
                Lowongan yang <span class="box-decoration-clone rounded-sm bg-accent px-1 text-ink">cocok</span> dengan keahlian dan akomodasi kerja Anda
            </h1>

            <p class="mt-5 max-w-xl text-lg leading-relaxed text-ink-muted">
                KITARA untuk pencari kerja disabilitas fisik, rungu, dan wicara. Setiap lowongan menampilkan skor kecocokan, akomodasi yang tersedia, dan saran pelatihan untuk keahlian yang belum terpenuhi.
            </p>

            @guest
                <div class="mt-8 flex w-full flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button :href="route('register')" size="lg" class="w-full justify-center sm:w-auto">
                        <x-heroicon-o-user-plus class="size-5 shrink-0" aria-hidden="true" />
                        Daftar sebagai pelamar
                    </x-ui.button>
                    <x-ui.button :href="route('jobs.index')" variant="secondary" size="lg" class="w-full justify-center sm:w-auto">
                        <x-heroicon-o-briefcase class="size-5 shrink-0" aria-hidden="true" />
                        Lihat lowongan
                    </x-ui.button>
                </div>
                <p class="mt-4 text-sm text-ink-muted">Pendaftaran gratis, verifikasi lewat email OTP.</p>
            @endguest

            @auth
                <div class="mt-8 w-full rounded-lg border border-line bg-surface-alt p-4 sm:p-5">
                    <p class="text-sm text-ink-muted">Masuk sebagai</p>
                    <p class="mt-1 text-lg font-bold text-ink">{{ auth()->user()->name }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @if (auth()->user()->role?->value === 'applicant')
                            <x-ui.button :href="route('jobs.index')">Cari lowongan</x-ui.button>
                            <x-ui.button :href="route('profile.edit')" variant="secondary">Ubah profil</x-ui.button>
                        @elseif (auth()->user()->role?->value === 'employer')
                            <x-ui.button :href="route('employer.jobs.index')">Lowongan saya</x-ui.button>
                            <x-ui.button :href="route('employer.jobs.create')" variant="secondary">Buat lowongan</x-ui.button>
                        @elseif (auth()->user()->role?->value === 'admin')
                            <x-ui.button :href="route('admin.dashboard')">Dashboard admin</x-ui.button>
                        @else
                            <x-ui.button :href="route('community.index')">Forum komunitas</x-ui.button>
                        @endif
                    </div>
                </div>
            @endauth
        </div>

        <div class="lg:col-span-6">
            <x-welcome.match-preview />
            <p class="mt-3 text-sm text-ink-muted">
                Skor kecocokan dihitung dari bobot keahlian wajib 3 dan pelengkap 1.
            </p>
        </div>
    </div>
</section>
