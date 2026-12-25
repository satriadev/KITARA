<x-layout.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">Dashboard</x-layout.nav-link>
<x-layout.nav-link href="{{ route('admin.jobs.pending') }}" :active="request()->routeIs('admin.jobs.*')">Antrian Lowongan</x-layout.nav-link>
<x-layout.nav-link href="{{ route('admin.events.pending') }}" :active="request()->routeIs('admin.events.*')">Antrian Acara</x-layout.nav-link>
<x-layout.nav-link href="{{ route('admin.reports.open') }}" :active="request()->routeIs('admin.reports.*')">Antrian Laporan</x-layout.nav-link>
<x-layout.nav-link href="{{ url('/') }}">Kembali ke Situs</x-layout.nav-link>
