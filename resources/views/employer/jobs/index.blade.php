<x-layout.app title="Lowongan Saya">
    <section aria-labelledby="jobs-heading" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 id="jobs-heading" class="text-2xl font-bold text-ink">Lowongan Saya</h1>
            <x-ui.button :href="route('employer.jobs.create')" variant="primary">Buat Lowongan</x-ui.button>
        </div>

        @forelse ($jobs as $job)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-ink">{{ $job->title }}</h2>
                        <p class="mt-1 text-sm text-ink-muted">
                            {{ $job->location }} &middot; {{ $job->work_type->label() }}
                            @if ($job->deadline_at)
                                &middot; Tenggat {{ $job->deadline_at->translatedFormat('d M Y') }}
                            @endif
                        </p>
                        @if ($job->moderation_note)
                            <p class="mt-2 text-sm text-ink">Catatan moderator: {{ $job->moderation_note }}</p>
                        @endif
                    </div>
                    <x-ui.badge
                        :variant="match ($job->status->value) { 'approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger', default => 'neutral' }"
                    >
                        {{ $job->status->label() }}
                    </x-ui.badge>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <x-ui.button :href="route('employer.jobs.applications', $job)" variant="primary">
                        <x-heroicon-o-users class="size-5" aria-hidden="true" />
                        Lihat Pelamar
                    </x-ui.button>
                    @if ($job->status->value !== 'closed')
                        <x-ui.button :href="route('employer.jobs.edit', $job)" variant="secondary">
                            <x-heroicon-o-pencil-square class="size-5" aria-hidden="true" />
                            Ubah
                        </x-ui.button>
                        <form method="post" action="{{ route('employer.jobs.close', $job) }}">
                            @csrf
                            <x-ui.button type="submit" variant="danger-ghost">
                                <x-heroicon-o-lock-closed class="size-5" aria-hidden="true" />
                                Tutup Lowongan
                            </x-ui.button>
                        </form>
                    @endif
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Belum ada lowongan">
                Lowongan yang Anda buat akan tampil di sini.
                <x-slot:action>
                    <x-ui.button :href="route('employer.jobs.create')" variant="primary">Buat Lowongan</x-ui.button>
                </x-slot:action>
            </x-ui.empty-state>
        @endforelse

        {{ $jobs->links() }}
    </section>
</x-layout.app>
