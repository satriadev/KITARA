@use('App\Enums\ApplicationStatus')

@props([
    'summary',
])

<dl class="grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-4">
    @foreach ([
        'Total lamaran' => $summary->total,
        'Dalam proses' => $summary->inProgress(),
        'Wawancara' => $summary->countFor(ApplicationStatus::Interview),
        'Diterima' => $summary->countFor(ApplicationStatus::Accepted),
    ] as $label => $value)
        <div class="space-y-1 bg-surface p-4 sm:p-5">
            <dt class="text-sm text-ink-muted">{{ $label }}</dt>
            <dd class="text-3xl font-bold tabular-nums text-ink">{{ $value }}</dd>
        </div>
    @endforeach
</dl>
