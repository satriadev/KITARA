<x-layout.admin>
    <main class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-2xl font-bold">Antrean Acara</h1>

        <form method="GET" action="{{ route('admin.events.pending') }}" class="mt-6 flex gap-2">
            <x-ui.input name="q" label="Cari acara" :value="$search" />
            <x-ui.button type="submit">Cari</x-ui.button>
        </form>

        @if ($events->isEmpty())
            <x-ui.empty-state title="Tidak ada acara menunggu" />
        @else
            <div class="mt-6 space-y-4">
                @foreach ($events as $event)
                    <article class="rounded-xl border p-4">
                        <h2 class="font-bold">{{ $event->title }}</h2>
                        <p class="text-sm">{{ $event->organizer_name }} · {{ $event->city }}</p>
                        <p class="mt-2">{{ $event->description }}</p>

                        @if ($event->evidence_path)
                            <a class="mt-2 inline-block underline" href="{{ route('admin.events.evidence', $event) }}">
                                Lihat bukti pendukung
                            </a>
                        @elseif ($event->evidence_url)
                            <a class="mt-2 inline-block underline" href="{{ $event->evidence_url }}" target="_blank" rel="noopener noreferrer">
                                Buka tautan bukti
                            </a>
                        @endif

                        <div class="mt-4 grid gap-3 md:grid-cols-3">
                            <form method="POST" action="{{ route('admin.events.approve', $event) }}">
                                @csrf
                                <label class="block" for="approve-note-{{ $event->id }}">Catatan</label>
                                <textarea id="approve-note-{{ $event->id }}" name="note" maxlength="1000" class="w-full rounded border p-2"></textarea>
                                <x-ui.button type="submit">Setujui</x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('admin.events.revision', $event) }}">
                                @csrf
                                <label class="block" for="revision-note-{{ $event->id }}">Catatan revisi</label>
                                <textarea id="revision-note-{{ $event->id }}" name="note" maxlength="1000" required class="w-full rounded border p-2"></textarea>
                                <x-ui.button type="submit">Minta revisi</x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('admin.events.reject', $event) }}">
                                @csrf
                                <label class="block" for="reject-note-{{ $event->id }}">Alasan tolak</label>
                                <textarea id="reject-note-{{ $event->id }}" name="note" maxlength="1000" required class="w-full rounded border p-2"></textarea>
                                <x-ui.button type="submit">Tolak</x-ui.button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{ $events->links() }}
    </main>
</x-layout.admin>
