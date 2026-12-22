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
    href="{{ route('admin.events.pending') }}"
    @if (request()->routeIs('admin.events.*')) aria-current="page" @endif
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('admin.events.*') ? 'bg-brand-soft text-brand' : '' }}"
>Antrian Acara</a>
<a
    href="{{ route('admin.reports.open') }}"
    @if (request()->routeIs('admin.reports.*')) aria-current="page" @endif
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft {{ request()->routeIs('admin.reports.*') ? 'bg-brand-soft text-brand' : '' }}"
>Antrian Laporan</a>
<a
    href="{{ url('/') }}"
    class="inline-flex min-h-11 items-center rounded-lg px-3 font-bold text-ink hover:bg-brand-soft"
>Kembali ke Situs</a>
