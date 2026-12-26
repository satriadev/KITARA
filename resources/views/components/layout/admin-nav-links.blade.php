<x-layout.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="heroicon-o-shield-check">Dashboard</x-layout.nav-link>
<x-layout.nav-link href="{{ route('admin.jobs.pending') }}" :active="request()->routeIs('admin.jobs.*')" icon="heroicon-o-briefcase">Antrian Lowongan</x-layout.nav-link>
<x-layout.nav-link href="{{ route('admin.events.pending') }}" :active="request()->routeIs('admin.events.*')" icon="heroicon-o-calendar-days">Antrian Acara</x-layout.nav-link>
<x-layout.nav-link href="{{ route('admin.reports.open') }}" :active="request()->routeIs('admin.reports.*')" icon="heroicon-o-flag">Antrian Laporan</x-layout.nav-link>
<x-layout.nav-link href="{{ url('/') }}" icon="heroicon-o-home">Kembali ke Situs</x-layout.nav-link>
