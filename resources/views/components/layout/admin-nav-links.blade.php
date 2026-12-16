<a
    href="{{ route('admin.dashboard') }}"
    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('admin.dashboard') ? 'bg-brand-soft text-brand' : '' }}"
>Dashboard</a>
<a
    href="{{ route('admin.jobs.pending') }}"
    @if (request()->routeIs('admin.jobs.*')) aria-current="page" @endif
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('admin.jobs.*') ? 'bg-brand-soft text-brand' : '' }}"
>Antrian Lowongan</a>
<a
    href="{{ url('/') }}"
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft"
>Kembali ke Situs</a>
