@props([
    'mobile' => false,
])
<a
    href="{{ url('/') }}"
    @if (request()->is('/')) aria-current="page" @endif
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->is('/') ? 'bg-brand-soft text-brand' : '' }}"
>Beranda</a>
@if (app()->isLocal())
    <a
        href="{{ url('/styleguide') }}"
        @if (request()->is('styleguide')) aria-current="page" @endif
        class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->is('styleguide') ? 'bg-brand-soft text-brand' : '' }}"
    >Styleguide</a>
@endif
@guest
    <a
        href="{{ route('login') }}"
        @if (request()->routeIs('login')) aria-current="page" @endif
        class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('login') ? 'bg-brand-soft text-brand' : '' }}"
    >Masuk</a>
    <a
        href="{{ route('register') }}"
        @if (request()->routeIs('register')) aria-current="page" @endif
        class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-brand hover:bg-brand-soft {{ request()->routeIs('register') ? 'bg-brand-soft' : '' }}"
    >Daftar</a>
@endguest
@auth
    <a
        href="{{ route('community.index') }}"
        @if (request()->routeIs('community.*')) aria-current="page" @endif
        class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('community.*') ? 'bg-brand-soft text-brand' : '' }}"
    >Komunitas</a>
    @if (in_array(auth()->user()?->role->value, ['applicant', 'general', 'employer', 'admin'], true))
        <a
            href="{{ route('events.index') }}"
            @if (request()->routeIs('events.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('events.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Acara</a>
    @endif
    @if (auth()->user()?->role->value === 'applicant')
        <a
            href="{{ route('jobs.index') }}"
            @if (request()->routeIs('jobs.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('jobs.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Lowongan</a>
        <a
            href="{{ route('applications.index') }}"
            @if (request()->routeIs('applications.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('applications.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Lamaran Saya</a>
        <a
            href="{{ route('trainings.index') }}"
            @if (request()->routeIs('trainings.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('trainings.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Pelatihan</a>
    @endif
    @if (in_array(auth()->user()?->role->value, ['applicant', 'general'], true))
        <a
            href="{{ route('sign-lessons.index') }}"
            @if (request()->routeIs('sign-lessons.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('sign-lessons.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Bahasa Isyarat</a>
    @endif
    @if (auth()->user()?->role->value === 'employer')
        <a
            href="{{ route('employer.jobs.index') }}"
            @if (request()->routeIs('employer.jobs.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('employer.jobs.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Lowongan Saya</a>
    @endif
    @if (auth()->user()?->role->value === 'admin')
        <a
            href="{{ route('admin.dashboard') }}"
            @if (request()->routeIs('admin.*')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('admin.*') ? 'bg-brand-soft text-brand' : '' }}"
        >Admin</a>
    @endif
    @if (auth()->user()?->email_verified_at === null)
        <a
            href="{{ route('otp.notice') }}"
            @if (request()->routeIs('otp.notice')) aria-current="page" @endif
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-warning-ink hover:bg-brand-soft"
        >Verifikasi OTP</a>
    @endif
    <a
        href="{{ route('profile.edit') }}"
        @if (request()->routeIs('profile.edit')) aria-current="page" @endif
        class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('profile.edit') ? 'bg-brand-soft text-brand' : '' }}"
    >Profil</a>
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button
            type="submit"
            class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ $mobile ? 'w-full text-left' : '' }}"
        >
            Keluar
        </button>
    </form>
@endauth
