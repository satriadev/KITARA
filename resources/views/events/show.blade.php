<x-layout.app :title="$event->title">
    <article aria-labelledby="event-title" class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <h1 id="event-title" class="text-2xl font-bold text-ink">{{ $event->title }}</h1>
            @if ($event->status->value !== 'approved')
                <x-ui.badge variant="warning">{{ $event->status->label() }}</x-ui.badge>
            @endif
        </div>

        <x-event.meta-line :event="$event" class="text-ink-muted" with-participants />

        @if ($isOrganizer)
            <section
                id="participants"
                aria-labelledby="participants-heading"
                class="scroll-mt-24 space-y-3 rounded-lg border border-line bg-surface p-4 shadow-sm"
            >
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="participants-heading" class="flex items-center gap-2 font-bold text-ink">
                        <x-heroicon-o-users class="size-5 text-brand" aria-hidden="true" />
                        Daftar Peserta
                    </h2>
                    <span class="text-sm font-bold text-ink-muted">{{ $participants->count() }} peserta</span>
                </div>

                @if ($participants->isNotEmpty())
                    <ul class="divide-y divide-line rounded-lg border border-line">
                        @foreach ($participants as $participant)
                            <li class="flex items-center gap-3 px-4 py-2.5">
                                <span
                                    class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-bold text-on-brand"
                                    aria-hidden="true"
                                >{{ mb_strtoupper(mb_substr($participant->name, 0, 1)) }}</span>
                                <span class="font-bold text-ink">{{ $participant->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-ink-muted">Belum ada peserta yang mendaftar.</p>
                @endif
            </section>
        @endif

        <section aria-labelledby="description-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="description-heading" class="font-bold text-ink">Deskripsi</h2>
                <x-a11y.speak-button target="event-description" />
            </div>
            <p id="event-description" class="mt-2 text-ink">{{ $event->description }}</p>
        </section>

        <section aria-labelledby="needs-heading" class="space-y-2">
            <h2 id="needs-heading" class="font-bold text-ink">Kebutuhan Acara</h2>
            <x-event.need-badges :event="$event" label="Jenis kebutuhan" class="flex flex-wrap gap-1" />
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
                        Hubungi Penyelenggara <span class="sr-only">(membuka tab baru)</span>
                    </x-ui.button>
                </p>
            @endif
        </section>

        <x-ui.alert variant="info" title="Perhatian soal dana">
            KITARA tidak memproses dana. Setiap kontribusi untuk acara ini diserahkan langsung
            kepada penyelenggara melalui kontak di atas, dengan kesepakatan kedua pihak.
        </x-ui.alert>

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
