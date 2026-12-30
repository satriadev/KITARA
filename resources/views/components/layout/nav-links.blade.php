@props([
    'mobile' => false,
])
<x-layout.nav-link href="{{ url('/') }}" :active="request()->is('/')" :icon="$mobile ? 'heroicon-o-home' : null">Beranda</x-layout.nav-link>
<x-layout.nav-link href="{{ route('community.index') }}" :active="request()->routeIs('community.*')" :icon="$mobile ? 'heroicon-o-users' : null">Komunitas</x-layout.nav-link>
<x-layout.nav-link href="{{ route('events.index') }}" :active="request()->routeIs('events.*')" :icon="$mobile ? 'heroicon-o-calendar-days' : null">Acara</x-layout.nav-link>
<x-layout.nav-link href="{{ route('jobs.index') }}" :active="request()->routeIs('jobs.*')" :icon="$mobile ? 'heroicon-o-briefcase' : null">Lowongan</x-layout.nav-link>
<x-layout.nav-link href="{{ route('trainings.index') }}" :active="request()->routeIs('trainings.*')" :icon="$mobile ? 'heroicon-o-academic-cap' : null">Pelatihan</x-layout.nav-link>
<x-layout.nav-link href="{{ route('sign-lessons.index') }}" :active="request()->routeIs('sign-lessons.*')" :icon="$mobile ? 'heroicon-o-hand-raised' : null">Bahasa Isyarat</x-layout.nav-link>
@auth
    @can('viewAny', App\Models\Application::class)
        <x-layout.nav-link href="{{ route('applications.index') }}" :active="request()->routeIs('applications.*')" :icon="$mobile ? 'heroicon-o-document-text' : null">Lamaran Saya</x-layout.nav-link>
    @endcan
    @can('create', App\Models\Job::class)
        <x-layout.nav-link href="{{ route('employer.jobs.index') }}" :active="request()->routeIs('employer.jobs.*')" :icon="$mobile ? 'heroicon-o-clipboard-document-list' : null">Lowongan Saya</x-layout.nav-link>
    @endcan
    @can('access-admin')
        <x-layout.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.*')" :icon="$mobile ? 'heroicon-o-shield-check' : null">Panel Admin</x-layout.nav-link>
    @endcan
    @if (auth()->user()?->email_verified_at === null)
        <x-layout.nav-link href="{{ route('otp.notice') }}" :active="request()->routeIs('otp.notice')" warning :icon="$mobile ? 'heroicon-o-key' : null">Verifikasi OTP</x-layout.nav-link>
    @endif
    @if ($mobile)
        <x-layout.nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')" :icon="$mobile ? 'heroicon-o-user' : null">Profil</x-layout.nav-link>
        <x-layout.logout-button full />
    @endif
@else
    @if ($mobile)
        <x-layout.nav-link href="{{ route('login') }}" :active="request()->routeIs('login')" :icon="$mobile ? 'heroicon-o-arrow-right-on-rectangle' : null">Masuk</x-layout.nav-link>
    @endif
@endauth
