<x-layout.app title="Acara Saya">
    <section aria-labelledby="my-events-heading" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 id="my-events-heading" class="text-2xl font-bold text-ink">Acara Saya</h1>
            <x-ui.button :href="route('events.create')" variant="primary">Buat Acara</x-ui.button>
        </div>

        <x-ui.alert variant="info" title="Perhatian soal dana">
            KITARA tidak memproses dana. Kontribusi untuk acara hanya boleh melalui kontak penyelenggara yang tertera.
        </x-ui.alert>

        @forelse ($events as $event)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-ink">{{ $event->title }}</h2>
                        <x-event.meta-line :event="$event" with-participants />
                    </div>
                    <x-ui.badge
                        :variant="match ($event->status->value) { 'approved' => 'success', 'pending' => 'warning', 'revision_requested' => 'warning', 'rejected' => 'danger', default => 'neutral' }"
                    >
                        {{ $event->status->label() }}
                    </x-ui.badge>
                </div>

                @if (in_array($event->status->value, ['revision_requested', 'rejected'], true) && $event->reviews->first()?->note)
                    <div class="mt-4">
                        <x-ui.alert variant="warning" title="Catatan Admin">
                            {{ $event->reviews->first()->note }}
                        </x-ui.alert>
                    </div>
                @endif

                <div class="mt-4 flex flex-wrap gap-3">
                    <x-ui.button
                        :href="route('events.show', $event)"
                        :aria-label="'Lihat detail acara: '.$event->title"
                        variant="secondary"
                    >Lihat Detail</x-ui.button>
                    <x-ui.button
                        :href="route('events.show', $event).'#participants'"
                        :aria-label="'Lihat pendaftar acara: '.$event->title"
                        variant="secondary"
                    >
                        <x-heroicon-o-users class="size-5" aria-hidden="true" />
                        Lihat Pendaftar
                    </x-ui.button>
                    @can('update', $event)
                        <x-ui.button :href="route('events.edit', $event)" variant="primary">
                            {{ $event->status->value === 'revision_requested' ? 'Ubah dan Kirim Ulang' : 'Ubah Acara' }}
                        </x-ui.button>
                    @endcan
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Belum ada acara">
                Acara yang Anda buat akan tampil di sini dan menunggu moderasi Admin.
                <x-slot:action>
                    <x-ui.button :href="route('events.create')" variant="primary">Buat Acara</x-ui.button>
                </x-slot:action>
            </x-ui.empty-state>
        @endforelse

        {{ $events->links() }}
    </section>
</x-layout.app>
