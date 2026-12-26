<x-layout.admin title="Antrean Laporan">
    <section aria-labelledby="queue-heading" class="space-y-6">
        <header class="flex flex-col gap-1 border-b border-line pb-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1">
                <h1 id="queue-heading" class="text-2xl font-semibold tracking-tight text-ink">Antrian laporan</h1>
                <p class="text-sm text-ink-muted">Tinjau laporan konten dari komunitas sebelum menindaklanjuti atau mengabaikan.</p>
            </div>
            <p class="text-sm font-medium text-ink-muted tabular-nums">
                {{ $reports->total() }} terbuka
            </p>
        </header>

        <div class="rounded-xl border border-line bg-surface-alt p-4">
            <x-form.filter-bar :action="route('admin.reports.open')" label="Cari laporan terbuka" class="items-end">
                <div class="min-w-60 flex-1">
                    <x-form.field name="q" label="Cari laporan">
                        <x-ui.input name="q" type="search" :value="$search" placeholder="Alasan atau isi konten" />
                    </x-form.field>
                </div>
                @if ($search !== '')
                    <a href="{{ route('admin.reports.open') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium text-ink-muted transition-colors hover:text-ink">Hapus filter</a>
                @endif
            </x-form.filter-bar>
        </div>

        <div class="space-y-4">
            @forelse ($reports as $report)
                <article
                    aria-labelledby="report-title-{{ $report->id }}"
                    class="overflow-hidden rounded-xl border border-line bg-surface"
                >
                    <header class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4 sm:px-6">
                        <div class="min-w-0 space-y-1">
                            <h2 id="report-title-{{ $report->id }}" class="text-lg font-semibold text-ink">
                                {{ $report->reportedContentKind() }}: {{ $report->reportedContentSummary() }}
                            </h2>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-muted">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-heroicon-o-user class="size-4 shrink-0" aria-hidden="true" />
                                    <span>Dilaporkan oleh {{ $report->reporter->name }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 tabular-nums">
                                    <x-heroicon-o-calendar class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</span>
                                </span>
                            </div>
                        </div>
                        <x-ui.badge variant="warning">Terbuka</x-ui.badge>
                    </header>

                    <div class="px-5 py-5 sm:px-6">
                        <div class="rounded-lg border border-warning-line bg-warning-surface px-4 py-3">
                            <p class="flex items-center gap-1.5 text-xs font-medium text-warning-ink">
                                <x-heroicon-o-flag class="size-4 shrink-0" aria-hidden="true" />
                                <span>Alasan laporan</span>
                            </p>
                            <p class="mt-1 max-w-prose text-sm leading-relaxed text-ink">{{ $report->reason }}</p>
                        </div>
                    </div>

                    <footer class="border-t border-line bg-surface-alt px-5 py-4 sm:px-6">
                        <div class="flex flex-wrap items-center gap-3">
                            <form method="post" action="{{ route('admin.reports.uphold', $report) }}">
                                @csrf
                                <x-ui.button
                                    type="submit"
                                    variant="danger"
                                    :aria-label="'Tindak lanjuti laporan konten: '.$report->reportedContentSummary()"
                                >Tindak lanjuti (hapus konten)</x-ui.button>
                            </form>
                            <form method="post" action="{{ route('admin.reports.dismiss', $report) }}">
                                @csrf
                                <x-ui.button
                                    type="submit"
                                    variant="secondary"
                                    :aria-label="'Abaikan laporan konten: '.$report->reportedContentSummary()"
                                >Abaikan laporan</x-ui.button>
                            </form>
                        </div>
                    </footer>
                </article>
            @empty
                <x-ui.empty-state title="Tidak ada laporan terbuka">
                    @if ($search !== '')
                        Tidak ada hasil untuk pencarian "{{ $search }}".
                    @else
                        Laporan yang belum ditangani akan tampil di sini.
                    @endif
                </x-ui.empty-state>
            @endforelse
        </div>

        {{ $reports->links() }}
    </section>
</x-layout.admin>
