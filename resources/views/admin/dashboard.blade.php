<x-layout.admin title="Dashboard Admin">
    <section aria-labelledby="admin-heading" class="space-y-6">
        <h1 id="admin-heading" class="text-2xl font-bold text-ink">Dashboard Admin</h1>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <x-ui.card>
                <p class="text-sm font-bold text-ink-muted">Lowongan menunggu moderasi</p>
                <p class="mt-1 text-3xl font-bold text-ink">{{ $summary->pendingJobs }}</p>
            </x-ui.card>
            <x-ui.card as="a" :href="route('admin.events.pending')">
                <p class="text-sm font-bold text-ink-muted">Acara menunggu moderasi</p>
                <p class="mt-1 text-3xl font-bold text-ink">{{ $summary->pendingEvents }}</p>
                <p class="mt-2 font-bold text-brand">Buka antrean acara</p>
            </x-ui.card>
            <x-ui.card as="a" :href="route('admin.reports.open')">
                <p class="text-sm font-bold text-ink-muted">Laporan terbuka</p>
                <p class="mt-1 text-3xl font-bold text-ink">{{ $summary->openReports }}</p>
                <p class="mt-2 font-bold text-brand">Buka antrean laporan</p>
            </x-ui.card>
        </div>

        <x-ui.card>
            <x-slot:header>
                <h2 class="font-bold text-ink">Pengguna Menurut Peran</h2>
            </x-slot:header>

            <x-ui.table caption="Jumlah pengguna menurut peran" :columns="['Peran', 'Jumlah']">
                @foreach ($summary->userCounts as $count)
                    <tr>
                        <td class="px-3 py-2 text-ink">{{ $count['role']->label() }}</td>
                        <td class="px-3 py-2 font-bold text-ink">{{ $count['total'] }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </section>
</x-layout.admin>
