@props([
    'mobile' => false,
])
@if (! $mobile && auth()->user()?->role->value === 'general')
    {{-- Desktop volunteer (general): only the four primary links; account actions live in the settings dropdown. --}}
    <x-layout.nav-link href="{{ url('/') }}" :active="request()->is('/')">Beranda</x-layout.nav-link>
    <x-layout.nav-link href="{{ route('community.index') }}" :active="request()->routeIs('community.*')">Komunitas</x-layout.nav-link>
    <x-layout.nav-link href="{{ route('events.index') }}" :active="request()->routeIs('events.*')">Acara</x-layout.nav-link>
    <x-layout.nav-link href="{{ route('sign-lessons.index') }}" :active="request()->routeIs('sign-lessons.*')">Bahasa Isyarat</x-layout.nav-link>
@elseif (! $mobile && (! auth()->check() || auth()->user()?->role->value === 'applicant'))
    {{-- Desktop applicant and guest: primary links stay visible, the rest move to "Lihat lebih banyak". Guest links hit auth middleware and redirect to login. --}}
    <div class="flex items-center gap-1">
        <x-layout.nav-link href="{{ url('/') }}" :active="request()->is('/')">Beranda</x-layout.nav-link>
        <x-layout.nav-link href="{{ route('events.index') }}" :active="request()->routeIs('events.*')">Acara</x-layout.nav-link>
        <x-layout.nav-link href="{{ route('jobs.index') }}" :active="request()->routeIs('jobs.*')">Lowongan</x-layout.nav-link>
        <div x-data="navDropdown" @click.outside="close()" class="relative">
            <button
                type="button"
                @click="toggle()"
                :aria-expanded="open.toString()"
                aria-haspopup="true"
                aria-controls="nav-more-menu"
                class="inline-flex min-h-11 items-center gap-1 rounded-lg px-3 font-bold underline-offset-4 hover:bg-brand-soft hover:underline hover:decoration-brand hover:decoration-2 {{ request()->routeIs('community.*', 'applications.*', 'sign-lessons.*', 'otp.notice', 'profile.edit', 'login', 'trainings.*') ? 'text-brand underline decoration-orange-500 decoration-2' : 'text-ink' }}"
            >
                Lihat lebih banyak
                <span :class="{ 'rotate-180': open }" class="inline-flex"><x-heroicon-o-chevron-down class="size-5" /></span>
            </button>

            <div
                id="nav-more-menu"
                x-show="open"
                x-cloak
                @keydown.escape.window="close()"
                class="absolute left-1/2 top-full z-50 mt-2 w-60 -translate-x-1/2 rounded-lg border border-line bg-surface p-2 shadow-lg"
            >
                <nav aria-label="Navigasi lainnya" class="flex flex-col">
                    <x-layout.nav-link href="{{ route('community.index') }}" :active="request()->routeIs('community.*')" icon="heroicon-o-users" class="w-full">Komunitas</x-layout.nav-link>
                    <x-layout.nav-link href="{{ route('applications.index') }}" :active="request()->routeIs('applications.*')" icon="heroicon-o-document-text" class="w-full">Lamaran Saya</x-layout.nav-link>
                    <x-layout.nav-link href="{{ route('trainings.index') }}" :active="request()->routeIs('trainings.*')" icon="heroicon-o-academic-cap" class="w-full">Pelatihan</x-layout.nav-link>
                    <x-layout.nav-link href="{{ route('sign-lessons.index') }}" :active="request()->routeIs('sign-lessons.*')" icon="heroicon-o-hand-raised" class="w-full">Bahasa Isyarat</x-layout.nav-link>
                    @auth
                        @if (auth()->user()?->email_verified_at === null)
                            <x-layout.nav-link href="{{ route('otp.notice') }}" :active="request()->routeIs('otp.notice')" warning icon="heroicon-o-key" class="w-full">Verifikasi OTP</x-layout.nav-link>
                        @endif
                        <x-layout.nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')" icon="heroicon-o-user" class="w-full">Profil</x-layout.nav-link>
                    @endauth
                </nav>
            </div>
        </div>
    </div>
@else
    {{-- Icons are shown only in the mobile menu; desktop links stay text-only. --}}
    <x-layout.nav-link href="{{ url('/') }}" :active="request()->is('/')" :icon="$mobile ? 'heroicon-o-home' : null">Beranda</x-layout.nav-link>
    <x-layout.nav-link href="{{ route('community.index') }}" :active="request()->routeIs('community.*')" :icon="$mobile ? 'heroicon-o-users' : null">Komunitas</x-layout.nav-link>
    <x-layout.nav-link href="{{ route('events.index') }}" :active="request()->routeIs('events.*')" :icon="$mobile ? 'heroicon-o-calendar-days' : null">Acara</x-layout.nav-link>
    @if (! auth()->check() || auth()->user()?->role->value === 'applicant')
        <x-layout.nav-link href="{{ route('jobs.index') }}" :active="request()->routeIs('jobs.*')" :icon="$mobile ? 'heroicon-o-briefcase' : null">Lowongan</x-layout.nav-link>
        <x-layout.nav-link href="{{ route('applications.index') }}" :active="request()->routeIs('applications.*')" :icon="$mobile ? 'heroicon-o-document-text' : null">Lamaran Saya</x-layout.nav-link>
        <x-layout.nav-link href="{{ route('trainings.index') }}" :active="request()->routeIs('trainings.*')" :icon="$mobile ? 'heroicon-o-academic-cap' : null">Pelatihan</x-layout.nav-link>
    @endif
    @if (! auth()->check() || in_array(auth()->user()?->role->value, ['applicant', 'general'], true))
        <x-layout.nav-link href="{{ route('sign-lessons.index') }}" :active="request()->routeIs('sign-lessons.*')" :icon="$mobile ? 'heroicon-o-hand-raised' : null">Bahasa Isyarat</x-layout.nav-link>
    @endif
    @if (auth()->user()?->role->value === 'employer')
        <x-layout.nav-link href="{{ route('employer.jobs.index') }}" :active="request()->routeIs('employer.jobs.*')" :icon="$mobile ? 'heroicon-o-clipboard-document-list' : null">Lowongan Saya</x-layout.nav-link>
    @endif
    @if (auth()->user()?->role->value === 'admin')
        <x-layout.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.*')" :icon="$mobile ? 'heroicon-o-shield-check' : null">Panel Admin</x-layout.nav-link>
    @endif
    @guest
        <x-layout.nav-link href="{{ route('login') }}" :active="request()->routeIs('login')" :icon="$mobile ? 'heroicon-o-arrow-right-on-rectangle' : null">Masuk</x-layout.nav-link>
    @endguest
    @auth
        @if (auth()->user()?->email_verified_at === null)
            <x-layout.nav-link href="{{ route('otp.notice') }}" :active="request()->routeIs('otp.notice')" warning :icon="$mobile ? 'heroicon-o-key' : null">Verifikasi OTP</x-layout.nav-link>
        @endif
        @if ($mobile || ! in_array(auth()->user()?->role->value, ['employer', 'admin'], true))
            <x-layout.nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')" :icon="$mobile ? 'heroicon-o-user' : null">Profil</x-layout.nav-link>
            <x-layout.logout-button :full="$mobile" />
        @endif
    @endauth
@endif
