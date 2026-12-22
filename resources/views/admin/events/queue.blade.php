<x-layout.admin title="Antrean Acara">
    <section aria-labelledby="queue-heading" class="space-y-6">
        <h1 id="queue-heading" class="text-2xl font-bold text-ink">Antrean Acara</h1>

        <x-form.filter-bar :action="route('admin.events.pending')" label="Cari acara menunggu">
            <x-form.field name="q" label="Kata kunci judul atau penyelenggara">
                <x-ui.input name="q" type="search" :value="$search" />
            </x-form.field>
        </x-form.filter-bar>

        @forelse ($events as $event)
            <x-ui.card as="article">
                <x-slot:header>
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-ink">{{ $event->title }}</h2>
                            <p class="mt-1 text-sm text-ink-muted">
                                {{ $event->organizer_name }} &middot; {{ $event->city ?: ($event->is_online ? 'Daring' : 'Lokasi tidak dicantumkan') }}
                            </p>
                        </div>
                        <x-ui.badge variant="warning">Menunggu</x-ui.badge>
                    </div>
                </x-slot:header>

                <div class="space-y-3">
                    <p class="text-ink">{{ $event->description }}</p>

                    <dl class="grid gap-2 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="font-bold text-ink">Waktu</dt>
                            <dd class="text-ink-muted">{{ $event->starts_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-bold text-ink">Lokasi</dt>
                            <dd class="text-ink-muted">{{ $event->location ?: ($event->is_online ? 'Daring' : '—') }}</dd>
                        </div>
                    </dl>

                    @if ($event->evidence_path)
                        <a class="inline-flex min-h-11 items-center underline" href="{{ route('admin.events.evidence', $event) }}">
                            Lihat bukti pendukung
                        </a>
                    @elseif ($event->evidence_url)
                        <a class="inline-flex min-h-11 items-center underline" href="{{ $event->evidence_url }}" target="_blank" rel="noopener noreferrer">
                            Buka tautan bukti
                        </a>
                    @endif
                </div>

                <x-slot:footer>
                    <div class="grid gap-4 md:grid-cols-3">
                        <form method="post" action="{{ route('admin.events.approve', $event) }}" class="space-y-2">
                            @csrf
                            <x-form.field name="note" id="approve-note-{{ $event->id }}" label="Catatan persetujuan (opsional)">
                                <textarea id="approve-note-{{ $event->id }}" name="note" maxlength="1000" class="min-h-24 w-full rounded border border-line px-3 py-2"></textarea>
                            </x-form.field>
                            <x-ui.button type="submit">Setujui</x-ui.button>
                        </form>
                        <form method="post" action="{{ route('admin.events.revision', $event) }}" class="space-y-2">
                            @csrf
                            <x-form.field name="note" id="revision-note-{{ $event->id }}" label="Catatan revisi (wajib)">
                                <textarea id="revision-note-{{ $event->id }}" name="note" maxlength="1000" required class="min-h-24 w-full rounded border border-line px-3 py-2"></textarea>
                            </x-form.field>
                            <x-ui.button type="submit" variant="secondary">Minta revisi</x-ui.button>
                        </form>
                        <form method="post" action="{{ route('admin.events.reject', $event) }}" class="space-y-2">
                            @csrf
                            <x-form.field name="note" id="reject-note-{{ $event->id }}" label="Alasan penolakan (wajib)">
                                <textarea id="reject-note-{{ $event->id }}" name="note" maxlength="1000" required class="min-h-24 w-full rounded border border-line px-3 py-2"></textarea>
                            </x-form.field>
                            <x-ui.button type="submit" variant="danger">Tolak</x-ui.button>
                        </form>
                    </div>
                </x-slot:footer>
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Tidak ada acara menunggu">
                Acara yang menunggu moderasi akan tampil di sini.
            </x-ui.empty-state>
        @endforelse

        {{ $events->links() }}
    </section>
</x-layout.admin>
