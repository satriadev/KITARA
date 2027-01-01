<footer data-surface="brand" class="border-t border-white/10 bg-neutral-950 text-white">
    <div class="mx-auto w-full max-w-6xl px-4 py-12 md:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-5">
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center rounded-lg">
                    <x-brand.logo variant="right-white" alt="KITARA" class="h-10 w-auto" />
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-neutral-300">
                    Platform kerja inklusif untuk penyandang disabilitas fisik, rungu, dan wicara. Menghubungkan pencari kerja dengan lowongan, pelatihan, acara, dan komunitas.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-7">
                <nav aria-labelledby="footer-nav-explore">
                    <h2 id="footer-nav-explore" class="text-sm font-bold text-white">Jelajahi</h2>
                    <ul class="mt-3 space-y-1">
                        <li><x-layout.footer-link :href="url('/')" :active="request()->is('/')">Beranda</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('jobs.index')" :active="request()->routeIs('jobs.*')">Lowongan</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('trainings.index')" :active="request()->routeIs('trainings.*')">Pelatihan</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('events.index')" :active="request()->routeIs('events.*')">Acara</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('community.index')" :active="request()->routeIs('community.*')">Komunitas</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('sign-lessons.index')" :active="request()->routeIs('sign-lessons.*')">Bahasa Isyarat</x-layout.footer-link></li>
                    </ul>
                </nav>

                <nav aria-labelledby="footer-nav-account">
                    <h2 id="footer-nav-account" class="text-sm font-bold text-white">Akun</h2>
                    <ul class="mt-3 space-y-1">
                        @guest
                            <li><x-layout.footer-link :href="route('login')" :active="request()->routeIs('login')">Masuk</x-layout.footer-link></li>
                            <li><x-layout.footer-link :href="route('register')" :active="request()->routeIs('register')">Daftar</x-layout.footer-link></li>
                        @endguest
                        @auth
                            <li><x-layout.footer-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">Profil</x-layout.footer-link></li>
                            @can('viewAny', App\Models\Application::class)
                                <li><x-layout.footer-link :href="route('applications.index')" :active="request()->routeIs('applications.*')">Lamaran Saya</x-layout.footer-link></li>
                            @endcan
                            @can('create', App\Models\Job::class)
                                <li><x-layout.footer-link :href="route('employer.jobs.index')" :active="request()->routeIs('employer.jobs.*')">Lowongan Saya</x-layout.footer-link></li>
                            @endcan
                            @can('access-admin')
                                <li><x-layout.footer-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">Panel Admin</x-layout.footer-link></li>
                            @endcan
                        @endauth
                    </ul>
                </nav>

                <nav aria-labelledby="footer-nav-info" class="col-span-2 sm:col-span-1">
                    <h2 id="footer-nav-info" class="text-sm font-bold text-white">Informasi</h2>
                    <ul class="mt-3 space-y-1">
                        <li><x-layout.footer-link :href="route('about')" :active="request()->routeIs('about')">Tentang KITARA</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('about').'#kredit'" :active="false">Kredit gambar</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('privacy')" :active="request()->routeIs('privacy')">Kebijakan Privasi</x-layout.footer-link></li>
                        <li><x-layout.footer-link :href="route('terms')" :active="request()->routeIs('terms')">Syarat dan Ketentuan</x-layout.footer-link></li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-2 border-t border-white/10 pt-8 text-sm text-neutral-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} KITARA</p>
            <p>KITARA tidak memproses dana</p>
        </div>
    </div>
</footer>
