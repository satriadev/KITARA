<x-layout.admin title="Dashboard Admin">
    <section aria-labelledby="admin-heading" class="space-y-6">
        <h1 id="admin-heading" class="text-2xl font-bold text-ink">Dashboard Admin</h1>

        <x-ui.card>
            <p class="text-sm font-bold text-ink-muted">Lowongan menunggu moderasi</p>
            <p class="mt-1 text-3xl font-bold text-ink">{{ $summary->pendingJobs }}</p>
        </x-ui.card>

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
