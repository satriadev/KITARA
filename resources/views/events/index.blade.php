<x-layout.app title="Acara Inklusif">
    <section aria-labelledby="events-heading" class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div class="space-y-2">
                <h1 id="events-heading" class="text-3xl font-bold text-ink">Acara Inklusif</h1>
                <p class="max-w-prose text-base text-ink-muted">
                    Lihat jadwal, lokasi, dan kebutuhan dukungan dari acara yang telah disetujui.
                </p>
            </div>
            @if (auth()->user()?->role->value === 'general')
                <x-ui.button :href="route('events.mine')" variant="secondary">Acara Saya</x-ui.button>
            @endif
        </div>

        <x-ui.alert variant="info" title="Perhatian soal dana">
            KITARA tidak memproses dana. Kontribusi untuk acara hanya boleh melalui kontak penyelenggara yang tertera.
        </x-ui.alert>

        <form
            method="get"
            action="{{ route('events.index') }}"
            role="search"
            aria-label="Cari acara"
            class="flex flex-col gap-3 sm:flex-row sm:items-end"
        >
            <div class="min-w-0 flex-1">
                <x-form.field
                    name="search"
                    label="Cari acara"
                    hint="Cari berdasarkan judul, kategori, deskripsi, lokasi, kota, atau penyelenggara."
                >
                    <x-ui.input
                        name="search"
                        type="search"
                        placeholder="Masukkan kata kunci"
                        :value="$search"
                    />
                </x-form.field>
            </div>
            <div class="flex gap-2">
                <x-ui.button type="submit" variant="primary" class="flex-1 justify-center sm:flex-none">
                    <x-heroicon-o-magnifying-glass class="size-5" aria-hidden="true" />
                    Cari acara
                </x-ui.button>
                @if ($search !== '')
                    <x-ui.button :href="route('events.index')" variant="secondary" class="flex-1 justify-center sm:flex-none">
                        Hapus pencarian
                    </x-ui.button>
                @endif
            </div>
        </form>

        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($events as $event)
                <x-event.card :event="$event" />
            @empty
                <x-ui.empty-state
                    :title="$search !== '' ? 'Tidak ada acara yang cocok' : 'Belum ada acara'"
                    class="sm:col-span-2"
                >
                    @if ($search !== '')
                        Coba kata kunci lain atau hapus pencarian.
                    @else
                        Acara yang telah disetujui Admin akan tampil di sini.
                    @endif
                </x-ui.empty-state>
            @endforelse
        </div>

        {{ $events->links() }}
    </section>
</x-layout.app>
