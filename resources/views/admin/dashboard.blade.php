<x-layout.app title="Dashboard Admin">
    <section aria-labelledby="admin-heading" class="space-y-6">
        <h1 id="admin-heading" class="text-2xl font-bold text-ink">Dashboard Admin</h1>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-ui.card>
                <p class="text-sm font-bold text-ink-muted">Lowongan menunggu moderasi</p>
                <p class="mt-1 text-3xl font-bold text-ink">{{ $summary->pendingJobs }}</p>
            </x-ui.card>

            <x-ui.card>
                <p class="text-sm font-bold text-ink-muted">Pengguna menurut peran</p>
                <dl class="mt-2 space-y-1">
                    @foreach ($summary->userCounts as $count)
                        <div class="flex items-center justify-between text-ink">
                            <dt>{{ $count['role']->label() }}</dt>
                            <dd class="font-bold">{{ $count['total'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-ui.card>
        </div>
    </section>
</x-layout.app>
