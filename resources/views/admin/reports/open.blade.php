<x-layout.admin>
    <h1 class="text-2xl font-bold">Antrean Laporan Konten</h1>

    <form method="GET" action="{{ route('admin.reports.open') }}" class="mt-6 flex gap-2">
        <x-ui.input name="q" label="Cari laporan" :value="$search" />
        <x-ui.button type="submit">Cari</x-ui.button>
    </form>

    @if ($reports->isEmpty())
        <x-ui.empty-state title="Tidak ada laporan terbuka" />
    @else
        <div class="mt-6 space-y-4">
            @foreach ($reports as $report)
                <article class="rounded-xl border p-4">
                    <h2 class="font-bold">{{ $report->reportedContentKind() }}: {{ $report->reportedContentSummary() }}</h2>
                    <p class="mt-1 text-sm">Alasan: {{ $report->reason }}</p>
                    <p class="text-sm">Pelapor: {{ $report->reporter->name }} · {{ $report->created_at->translatedFormat('d M Y H:i') }}</p>

                    <div class="mt-4 flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('admin.reports.uphold', $report) }}">
                            @csrf
                            <x-ui.button type="submit" variant="danger">Tindak lanjuti (hapus konten)</x-ui.button>
                        </form>
                        <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}">
                            @csrf
                            <x-ui.button type="submit" variant="secondary">Abaikan laporan</x-ui.button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{ $reports->links() }}
</x-layout.admin>
