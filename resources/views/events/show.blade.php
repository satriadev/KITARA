<x-layout.app :title="$event->title">
    <article aria-labelledby="event-title" class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <h1 id="event-title" class="text-2xl font-bold text-ink">{{ $event->title }}</h1>
            @if ($event->status->value !== 'approved')
                <x-ui.badge variant="warning">{{ $event->status->label() }}</x-ui.badge>
            @endif
        </div>

        <p class="text-ink-muted">
            {{ $event->starts_at->translatedFormat('d M Y, H:i') }} &middot;
            {{ $event->is_online ? 'Daring' : $event->location }} &middot; {{ $event->city }} &middot;
            {{ $event->participants_count }} peserta
        </p>

        <section aria-labelledby="description-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="description-heading" class="font-bold text-ink">Deskripsi</h2>
                <x-a11y.speak-button target="event-description" />
            </div>
            <p id="event-description" class="mt-2 text-ink">{{ $event->description }}</p>
        </section>

        <section aria-labelledby="needs-heading" class="space-y-2">
            <h2 id="needs-heading" class="font-bold text-ink">Kebutuhan Acara</h2>
            <ul class="flex flex-wrap gap-1" aria-label="Jenis kebutuhan">
                @foreach ($event->needs['types'] as $needType)
                    <li>
                        <x-ui.badge variant="accent">
                            {{ \App\Enums\EventNeedType::from($needType)->label() }}
                        </x-ui.badge>
                    </li>
                @endforeach
            </ul>
            <p class="text-ink">{{ $event->needs['notes'] }}</p>
            @if ($event->fund_plan)
                <p class="text-ink">
                    <span class="font-bold">Rencana penggunaan dana:</span> {{ $event->fund_plan }}
                </p>
            @endif
        </section>

        <section aria-labelledby="organizer-heading" class="space-y-2">
            <h2 id="organizer-heading" class="font-bold text-ink">Penyelenggara</h2>
            <p class="text-ink">{{ $event->organizer_name }} &middot; {{ $event->city }}</p>

            @if ($whatsappUrl)
                <p>
                    <x-ui.button
                        :href="$whatsappUrl"
                        variant="primary"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Hubungi Penyelenggara
                    </x-ui.button>
                </p>
            @endif
        </section>

        <x-ui.alert variant="info" title="Perhatian soal dana">
            KITARA tidak memproses dana. Setiap kontribusi untuk acara ini diserahkan langsung
            kepada penyelenggara melalui kontak di atas, dengan kesepakatan kedua pihak.
        </x-ui.alert>

        @if ($isOrganizer)
            <section aria-labelledby="participants-heading" class="space-y-2">
                <h2 id="participants-heading" class="font-bold text-ink">Daftar Peserta</h2>
                <ul class="list-disc pl-5 text-ink">
                    @forelse ($participants as $participant)
                        <li>{{ $participant->name }}</li>
                    @empty
                        <li class="text-ink-muted">Belum ada peserta yang mendaftar.</li>
                    @endforelse
                </ul>
            </section>
        @endif

        @if ($joined)
            <form method="post" action="{{ route('events.leave', $event) }}">
                @csrf
                <x-ui.button type="submit" variant="danger">Batalkan Pendaftaran</x-ui.button>
            </form>
        @elseif ($canJoin)
            <form method="post" action="{{ route('events.join', $event) }}">
                @csrf
                <x-ui.button type="submit" variant="primary">Daftar sebagai Peserta</x-ui.button>
            </form>
        @endif

        <p>
            <a href="{{ route('events.index') }}" class="font-bold text-brand underline hover:text-brand-hover">
                Kembali ke daftar acara
            </a>
        </p>
    </article>
</x-layout.app>
