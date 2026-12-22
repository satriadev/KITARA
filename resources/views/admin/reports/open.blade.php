<x-layout.admin title="Antrean Laporan">
    <section aria-labelledby="queue-heading" class="space-y-6">
        <h1 id="queue-heading" class="text-2xl font-bold text-ink">Antrean Laporan Konten</h1>

        <x-form.filter-bar :action="route('admin.reports.open')" label="Cari laporan terbuka">
            <x-form.field name="q" label="Kata kunci alasan atau isi konten">
                <x-ui.input name="q" type="search" :value="$search" />
            </x-form.field>
        </x-form.filter-bar>

        @forelse ($reports as $report)
            <x-ui.card as="article">
                <x-slot:header>
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <h2 class="font-bold text-ink">{{ $report->reportedContentKind() }}: {{ $report->reportedContentSummary() }}</h2>
                        <x-ui.badge variant="warning">Terbuka</x-ui.badge>
                    </div>
                </x-slot:header>

                <dl class="grid gap-2 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-bold text-ink">Alasan laporan</dt>
                        <dd class="text-ink-muted">{{ $report->reason }}</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-ink">Pelapor</dt>
                        <dd class="text-ink-muted">{{ $report->reporter->name }} &middot; {{ $report->created_at->translatedFormat('d M Y H:i') }}</dd>
                    </div>
                </dl>

                <x-slot:footer>
                    <div class="flex flex-wrap gap-3">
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
                </x-slot:footer>
            </x-ui.card>
        @empty
            <x-ui.empty-state title="Tidak ada laporan terbuka">
                Laporan yang belum ditangani akan tampil di sini.
            </x-ui.empty-state>
        @endforelse

        {{ $reports->links() }}
    </section>
</x-layout.admin>
