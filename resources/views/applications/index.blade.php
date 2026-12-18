<x-layout.app title="Lamaran Saya">
    <section aria-labelledby="applications-heading" class="space-y-6">
        <h1 id="applications-heading" class="text-2xl font-bold text-ink">Lamaran Saya</h1>

        @forelse ($applications as $application)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h2 class="font-bold text-ink">
                            <a href="{{ route('jobs.show', $application->job) }}" class="hover:text-brand">
                                {{ $application->job->title }}
                            </a>
                        </h2>
                        <p class="mt-1 text-sm text-ink-muted">
                            {{ $application->job->location }} &middot; {{ $application->created_at->translatedFormat('d M Y') }}
                        </p>
                    </div>
                    <x-ui.badge
                        :variant="match ($application->status->value) { 'accepted' => 'success', 'rejected' => 'danger', 'interview' => 'brand', 'reviewed' => 'warning', default => 'neutral' }"
                    >
                        {{ $application->status->label() }}
                    </x-ui.badge>
                </div>

                @if ($application->message)
                    <p class="mt-3 text-ink">Pesan: {{ $application->message }}</p>
                @endif
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Belum ada lamaran">
                Temukan lowongan yang cocok, lalu kirim lamaran pertama Anda.
                <x-slot:action>
                    <x-ui.button :href="route('jobs.index')" variant="primary">Cari Lowongan</x-ui.button>
                </x-slot:action>
            </x-ui.empty-state>
        @endforelse

        {{ $applications->links() }}
    </section>
</x-layout.app>
