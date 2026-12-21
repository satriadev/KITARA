<x-layout.app title="Acara Inklusif">
    <section aria-labelledby="events-heading" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 id="events-heading" class="text-2xl font-bold text-ink">Acara Inklusif</h1>
            @if (auth()->user()?->role->value === 'general')
                <x-ui.button :href="route('events.mine')" variant="secondary">Acara Saya</x-ui.button>
            @endif
        </div>

        <x-ui.alert variant="info" title="Perhatian soal dana">
            KITARA tidak memproses dana. Kontribusi untuk acara hanya boleh melalui kontak penyelenggara yang tertera.
        </x-ui.alert>

        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($events as $event)
                <x-event.card :event="$event" />
            @empty
                <x-ui.empty-state title="Belum ada acara" class="sm:col-span-2">
                    Acara yang telah disetujui Admin akan tampil di sini.
                </x-ui.empty-state>
            @endforelse
        </div>

        {{ $events->links() }}
    </section>
</x-layout.app>
