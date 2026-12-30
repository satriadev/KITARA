<x-layout.app :title="$event->title">
    {{-- Leaflet Assets & Map Script Initialization --}}
    @if (!$event->is_online && $coordinates)
        @push('styles')
            <link
                rel="stylesheet"
                href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
                crossorigin=""
            />
            <style>
                .leaflet-popup-content-wrapper {
                    border-radius: 0.875rem;
                    padding: 0.25rem;
                    box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
                }
                .leaflet-popup-content {
                    margin: 0.75rem 1rem;
                    line-height: 1.4;
                    font-family: inherit;
                }
            </style>
        @endpush

        @push('scripts')
            <script
                src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                crossorigin=""
            ></script>
        @endpush
    @endif

    <article aria-labelledby="event-title" class="space-y-8">
        {{-- Breadcrumb & Navigation --}}
        <div>
            <a
                href="{{ route('events.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-brand hover:text-brand-hover"
            >
                <x-heroicon-o-arrow-left class="size-4 shrink-0" aria-hidden="true" />
                Kembali ke daftar acara
            </a>
        </div>

        {{-- Header Section --}}
        <header class="space-y-4 rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center gap-2">
                @if ($event->category)
                    <x-ui.badge variant="brand">{{ $event->category }}</x-ui.badge>
                @endif

                @if ($event->is_online)
                    <x-ui.badge variant="accent" class="gap-1.5">
                        <x-heroicon-o-video-camera class="size-3.5" aria-hidden="true" />
                        Acara Daring (Online)
                    </x-ui.badge>
                @else
                    <x-ui.badge variant="neutral" class="gap-1.5">
                        <x-heroicon-o-map-pin class="size-3.5 text-brand" aria-hidden="true" />
                        Tatap Muka di Lokasi
                    </x-ui.badge>
                @endif

                @if ($event->status->value !== 'approved')
                    <x-ui.badge variant="warning">{{ $event->status->label() }}</x-ui.badge>
                @endif
            </div>

            <h1 id="event-title" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-ink leading-tight">
                {{ $event->title }}
            </h1>

            <x-event.meta-line :event="$event" class="text-base text-ink-muted" with-participants />

            {{-- Quick Highlights Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
                <div class="flex items-start gap-3 rounded-xl border border-line/70 bg-neutral-50/50 p-3.5 dark:bg-neutral-800/30">
                    <x-heroicon-o-calendar class="size-5 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                    <div>
                        <span class="block text-xs font-semibold text-ink-muted">Waktu Pelaksanaan</span>
                        <span class="text-sm font-bold text-ink">{{ $event->starts_at->translatedFormat('d M Y, H:i') }} WIB</span>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-line/70 bg-neutral-50/50 p-3.5 dark:bg-neutral-800/30">
                    <x-heroicon-o-map-pin class="size-5 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                    <div>
                        <span class="block text-xs font-semibold text-ink-muted">Lokasi / Format</span>
                        <span class="text-sm font-bold text-ink">{{ $event->is_online ? 'Daring (Online)' : $event->city }}</span>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-line/70 bg-neutral-50/50 p-3.5 dark:bg-neutral-800/30">
                    <x-heroicon-o-users class="size-5 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                    <div>
                        <span class="block text-xs font-semibold text-ink-muted">Jumlah Peserta</span>
                        <span class="text-sm font-bold text-ink">{{ $event->participants_count }} Peserta</span>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-line/70 bg-neutral-50/50 p-3.5 dark:bg-neutral-800/30">
                    <x-heroicon-o-user-group class="size-5 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                    <div>
                        <span class="block text-xs font-semibold text-ink-muted">Penyelenggara</span>
                        <span class="text-sm font-bold text-ink truncate max-w-[140px] block" title="{{ $event->organizer_name }}">
                            {{ $event->organizer_name }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            {{-- Primary Column (Left 2 cols) --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Organizer Participant Management --}}
                @if ($isOrganizer)
                    <section
                        id="participants"
                        aria-labelledby="participants-heading"
                        class="scroll-mt-24 space-y-4 rounded-2xl border border-line bg-surface p-6 shadow-sm"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                            <h2 id="participants-heading" class="flex items-center gap-2 text-lg font-bold text-ink">
                                <x-heroicon-o-users class="size-5 text-brand" aria-hidden="true" />
                                Daftar Peserta
                            </h2>
                            <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-bold text-brand">
                                {{ $participants->count() }} peserta
                            </span>
                        </div>

                        @if ($participants->isNotEmpty())
                            <ul class="divide-y divide-line rounded-xl border border-line overflow-hidden">
                                @foreach ($participants as $participant)
                                    <li class="flex items-center gap-3 px-4 py-3 bg-surface hover:bg-neutral-50/60 dark:hover:bg-neutral-800/20 transition-colors">
                                        <span
                                            class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-bold text-on-brand"
                                            aria-hidden="true"
                                        >{{ mb_strtoupper(mb_substr($participant->name, 0, 1)) }}</span>
                                        <div class="min-w-0 flex-1">
                                            <span class="font-bold text-ink block truncate">{{ $participant->name }}</span>
                                            <span class="text-xs text-ink-muted block truncate">{{ $participant->email }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-ink-muted">Belum ada peserta yang mendaftar.</p>
                        @endif
                    </section>
                @endif

                {{-- Event Description --}}
                <section aria-labelledby="description-heading" class="rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4">
                        <h2 id="description-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                            <x-heroicon-o-document-text class="size-5 text-brand" aria-hidden="true" />
                            Deskripsi
                        </h2>
                        <x-a11y.speak-button target="event-description" />
                    </div>
                    <p id="event-description" class="text-ink leading-relaxed whitespace-pre-line text-base">
                        {{ $event->description }}
                    </p>
                </section>

                {{-- Interactive Map & Location Section --}}
                <section aria-labelledby="location-heading" class="rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4">
                        <h2 id="location-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                            <x-heroicon-o-map-pin class="size-5 text-brand" aria-hidden="true" />
                            Lokasi Acara
                        </h2>
                        <span class="text-sm font-semibold text-ink-muted">
                            {{ $event->is_online ? 'Platform Daring' : $event->city }}
                        </span>
                    </div>

                    @if ($event->is_online)
                        <div class="flex items-start gap-4 rounded-xl border border-brand/20 bg-brand-soft/40 p-5 text-ink">
                            <x-heroicon-o-video-camera class="size-6 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                            <div class="space-y-1">
                                <h3 class="font-bold text-ink text-base">Diselenggarakan Secara Daring</h3>
                                <p class="text-sm text-ink-muted leading-relaxed">
                                    {{ $event->location ?? 'Acara ini diselenggarakan secara daring melalui platform video conference.' }}
                                    Tautan konferensi video (Zoom/Google Meet) akan dibagikan langsung oleh pihak penyelenggara kepada peserta yang terdaftar.
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- Venue Information Details --}}
                        <div class="rounded-xl border border-line/80 bg-neutral-50/60 p-4 dark:bg-neutral-800/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-brand">Tempat / Venue</span>
                                </div>
                                <p class="text-base font-bold text-ink">{{ $event->location }}</p>
                                <p class="text-sm text-ink-muted">{{ $event->city }}, Indonesia</p>
                            </div>

                            @if ($coordinates)
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <x-ui.button
                                        :href="'https://www.google.com/maps/search/?api=1&query=' . $coordinates['lat'] . ',' . $coordinates['lng']"
                                        variant="secondary"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="gap-1.5 text-xs font-bold"
                                    >
                                        <x-heroicon-o-arrow-top-right-on-square class="size-4" aria-hidden="true" />
                                        Google Maps <span class="sr-only">(membuka tab baru)</span>
                                    </x-ui.button>
                                </div>
                            @endif
                        </div>

                        {{-- Leaflet Interactive Map Container --}}
                        <div class="space-y-3">
                            <div
                                id="event-map"
                                x-data="eventMap"
                                data-lat="{{ $coordinates['lat'] ?? '' }}"
                                data-lng="{{ $coordinates['lng'] ?? '' }}"
                                data-tile-url="{{ config('maps.osm_tile_url') }}"
                                data-title="{{ $event->title }}"
                                data-venue="{{ $event->location ?? $event->city }}"
                                class="h-80 sm:h-96 w-full rounded-xl border border-line shadow-inner overflow-hidden z-0 bg-neutral-100 dark:bg-neutral-800"
                                role="region"
                                aria-label="Peta lokasi: {{ $event->title }}"
                            >
                                <noscript>
                                    <div class="flex h-full items-center justify-center p-6 text-center text-ink-muted">
                                        <p>Silakan aktifkan JavaScript di peramban Anda untuk melihat peta lokasi interaktif.</p>
                                    </div>
                                </noscript>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted px-1">
                                <span class="flex items-center gap-1.5">
                                    <x-heroicon-o-globe-alt class="size-4 text-brand" aria-hidden="true" />
                                    Peta OpenStreetMap interaktif &middot; Tanpa biaya API
                                </span>
                                @if ($coordinates)
                                    <span class="font-mono text-[11px] text-ink-muted">
                                        {{ number_format($coordinates['lat'], 5) }}, {{ number_format($coordinates['lng'], 5) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </section>

                {{-- Event Needs Section --}}
                <section aria-labelledby="needs-heading" class="rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="border-b border-line pb-4">
                        <h2 id="needs-heading" class="flex items-center gap-2 text-xl font-bold text-ink">
                            <x-heroicon-o-hand-raised class="size-5 text-brand" aria-hidden="true" />
                            Kebutuhan Acara
                        </h2>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <span class="block text-xs font-semibold text-ink-muted mb-1.5">Bentuk Dukungan yang Dibutuhkan:</span>
                            <x-event.need-badges :event="$event" label="Jenis kebutuhan" class="flex flex-wrap gap-2" />
                        </div>

                        <p class="text-ink leading-relaxed">{{ $event->needs['notes'] }}</p>

                        @if ($event->fund_plan)
                            <div class="rounded-xl border border-line/80 bg-neutral-50/70 p-4 dark:bg-neutral-800/40 text-ink space-y-1">
                                <span class="font-bold text-sm text-ink block">Rencana penggunaan dana:</span>
                                <p class="text-sm leading-relaxed text-ink">{{ $event->fund_plan }}</p>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Sidebar Column (Right 1 col) --}}
            <aside class="space-y-6 lg:sticky lg:top-24">
                {{-- Join / Registration Card --}}
                <div class="rounded-2xl border border-line bg-surface p-6 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-ink flex items-center gap-2">
                        <x-heroicon-o-ticket class="size-5 text-brand" aria-hidden="true" />
                        Pendaftaran Acara
                    </h2>

                    @if ($joined)
                        <div class="rounded-xl border border-success-line bg-success-surface p-4 text-success-ink space-y-2">
                            <p class="font-bold text-sm flex items-center gap-1.5">
                                <x-heroicon-o-check-circle class="size-5 shrink-0" aria-hidden="true" />
                                Anda terdaftar sebagai peserta
                            </p>
                            <p class="text-xs">
                                Penyelenggara akan menghubungi Anda atau mengirimkan informasi teknis menjelang hari kegiatan.
                            </p>
                        </div>

                        <form method="post" action="{{ route('events.leave', $event) }}">
                            @csrf
                            <x-ui.button type="submit" variant="danger" class="w-full justify-center">
                                Batalkan Pendaftaran
                            </x-ui.button>
                        </form>
                    @elseif ($canJoin)
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Pendaftaran terbuka untuk umum dan penyandang disabilitas. Klik tombol di bawah untuk mendaftarkan diri.
                        </p>

                        <form method="post" action="{{ route('events.join', $event) }}">
                            @csrf
                            <x-ui.button type="submit" variant="primary" class="w-full justify-center py-3 text-base shadow-sm">
                                Daftar sebagai Peserta
                            </x-ui.button>
                        </form>
                    @else
                        <p class="text-sm text-ink-muted">
                            Pendaftaran peserta dikelola oleh penyelenggara acara.
                        </p>
                    @endif

                    <div class="pt-3 border-t border-line flex items-center justify-between text-xs text-ink-muted">
                        <span>Total Peserta Terdaftar</span>
                        <span class="font-bold text-ink">{{ $event->participants_count }} orang</span>
                    </div>
                </div>

                {{-- Organizer Contact Card --}}
                <section aria-labelledby="organizer-heading" class="rounded-2xl border border-line bg-surface p-6 shadow-sm space-y-4">
                    <h2 id="organizer-heading" class="text-lg font-bold text-ink flex items-center gap-2">
                        <x-heroicon-o-user-circle class="size-5 text-brand" aria-hidden="true" />
                        Penyelenggara
                    </h2>

                    <div class="space-y-1">
                        <p class="text-base font-bold text-ink">{{ $event->organizer_name }}</p>
                        <p class="text-sm text-ink-muted">{{ $event->city }}</p>
                    </div>

                    @if ($whatsappUrl)
                        <div>
                            <x-ui.button
                                :href="$whatsappUrl"
                                variant="primary"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full justify-center gap-2"
                            >
                                <x-heroicon-o-chat-bubble-left-ellipsis class="size-5" aria-hidden="true" />
                                Hubungi Penyelenggara <span class="sr-only">(membuka tab baru)</span>
                            </x-ui.button>
                        </div>
                    @endif

                    <x-ui.alert variant="info" title="Perhatian soal dana">
                        KITARA tidak memproses dana. Setiap kontribusi untuk acara ini diserahkan langsung
                        kepada penyelenggara melalui kontak di atas, dengan kesepakatan kedua pihak.
                    </x-ui.alert>
                </section>
            </aside>
        </div>
    </article>
</x-layout.app>
