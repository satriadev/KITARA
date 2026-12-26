<x-layout.admin title="Antrean Acara">
    <section aria-labelledby="queue-heading" class="space-y-6">
        <header class="flex flex-col gap-1 border-b border-line pb-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1">
                <h1 id="queue-heading" class="text-2xl font-semibold tracking-tight text-ink">Antrean acara</h1>
                <p class="text-sm text-ink-muted">Periksa detail dan bukti pendukung sebelum acara dipublikasikan.</p>
            </div>
            <p class="text-sm font-medium text-ink-muted tabular-nums">
                {{ $events->total() }} menunggu
            </p>
        </header>

        <div class="rounded-xl border border-line bg-surface-alt p-4">
            <x-form.filter-bar :action="route('admin.events.pending')" label="Cari acara menunggu" class="items-end">
                <div class="min-w-60 flex-1">
                    <x-form.field name="q" label="Cari acara">
                        <x-ui.input name="q" type="search" :value="$search" placeholder="Judul atau nama penyelenggara" />
                    </x-form.field>
                </div>
                @if ($search !== '')
                    <a href="{{ route('admin.events.pending') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium text-ink-muted transition-colors hover:text-ink">Hapus filter</a>
                @endif
            </x-form.filter-bar>
        </div>

        <div class="space-y-4">
            @forelse ($events as $event)
                <article
                    aria-labelledby="event-title-{{ $event->id }}"
                    class="overflow-hidden rounded-xl border border-line bg-surface"
                >
                    <header class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4 sm:px-6">
                        <div class="min-w-0 space-y-1">
                            <h2 id="event-title-{{ $event->id }}" class="text-lg font-semibold text-ink">{{ $event->title }}</h2>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-muted">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-heroicon-o-user-group class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $event->organizer_name }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-heroicon-o-map-pin class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $event->city ?: ($event->is_online ? 'Daring' : 'Lokasi tidak dicantumkan') }}</span>
                                </span>
                                @if ($event->starts_at)
                                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                                        <x-heroicon-o-calendar class="size-4 shrink-0" aria-hidden="true" />
                                        <span>{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <x-ui.badge variant="warning">Menunggu</x-ui.badge>
                    </header>

                    <div class="space-y-5 px-5 py-5 sm:px-6">
                        <p class="max-w-prose text-sm leading-relaxed text-ink">{{ $event->description }}</p>

                        <div @class([
                            'rounded-lg border px-4 py-3',
                            'border-line bg-brand-soft' => $event->evidence_path || $event->evidence_url,
                            'border-warning-line bg-warning-surface' => ! $event->evidence_path && ! $event->evidence_url,
                        ])>
                            <p @class([
                                'flex items-center gap-1.5 text-xs font-medium',
                                'text-brand' => $event->evidence_path || $event->evidence_url,
                                'text-warning-ink' => ! $event->evidence_path && ! $event->evidence_url,
                            ])>
                                <x-heroicon-o-document-check class="size-4 shrink-0" aria-hidden="true" />
                                <span>Verifikasi bukti pendukung</span>
                            </p>
                            @if ($event->evidence_path)
                                <a class="mt-1 inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-brand underline transition-colors hover:text-brand-hover" href="{{ route('admin.events.evidence', $event) }}">Lihat bukti pendukung</a>
                            @elseif ($event->evidence_url)
                                <a class="mt-1 inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-brand underline transition-colors hover:text-brand-hover" href="{{ $event->evidence_url }}" target="_blank" rel="noopener noreferrer">
                                    <span>Buka tautan bukti</span>
                                    <x-heroicon-m-arrow-top-right-on-square class="size-3.5 shrink-0" aria-hidden="true" />
                                </a>
                            @else
                                <p class="mt-1 text-sm text-warning-ink">Belum menyertakan bukti pendukung.</p>
                            @endif
                        </div>

                        <dl class="grid gap-4 border-t border-line pt-4 sm:grid-cols-2">
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-ink-muted">Waktu pelaksanaan</dt>
                                <dd class="text-sm text-ink tabular-nums">{{ $event->starts_at?->translatedFormat('d M Y, H:i') ?? '—' }}</dd>
                            </div>
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-ink-muted">Lokasi</dt>
                                <dd class="text-sm text-ink">{{ $event->location ?: ($event->is_online ? 'Daring' : '—') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <footer class="border-t border-line bg-surface-alt px-5 py-4 sm:px-6">
                        <div class="grid gap-5 md:grid-cols-3">
                            <x-admin.note-form
                                :action="route('admin.events.approve', $event)"
                                :field-id="'approve-note-'.$event->id"
                                label="Catatan persetujuan (opsional)"
                                button="Setujui"
                                :button-label="'Setujui acara: '.$event->title"
                                rows="2"
                            />
                            <x-admin.note-form
                                :action="route('admin.events.revision', $event)"
                                :field-id="'revision-note-'.$event->id"
                                label="Catatan revisi (wajib)"
                                button="Minta revisi"
                                :button-label="'Minta revisi acara: '.$event->title"
                                variant="secondary"
                                rows="2"
                                required
                            />
                            <x-admin.note-form
                                :action="route('admin.events.reject', $event)"
                                :field-id="'reject-note-'.$event->id"
                                label="Alasan penolakan (wajib)"
                                button="Tolak"
                                :button-label="'Tolak acara: '.$event->title"
                                variant="danger"
                                rows="2"
                                required
                            />
                        </div>
                    </footer>
                </article>
            @empty
                <x-ui.empty-state title="Tidak ada acara menunggu">
                    @if ($search !== '')
                        Tidak ada hasil untuk pencarian "{{ $search }}".
                    @else
                        Acara yang menunggu moderasi akan tampil di sini.
                    @endif
                </x-ui.empty-state>
            @endforelse
        </div>

        {{ $events->links() }}
    </section>
</x-layout.admin>
