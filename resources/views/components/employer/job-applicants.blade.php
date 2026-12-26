@props([
    'job',
    'rows',
])

<div class="rounded-xl border border-line bg-surface-alt p-4 lg:w-64 lg:shrink-0">
    <div class="flex items-baseline justify-between gap-3">
        <p class="text-sm text-ink-muted">Pelamar</p>
        <p class="text-2xl font-bold leading-none tabular-nums text-ink">{{ $job->applications_count }}</p>
    </div>

    @if ($rows === [])
        <p class="mt-2 text-sm text-ink-muted">Belum ada pelamar</p>
    @else
        <ul class="mt-3 flex flex-wrap gap-x-3 gap-y-1 border-t border-line pt-3 text-sm" aria-label="Rincian status pelamar">
            @foreach ($rows as $row)
                <li class="inline-flex items-baseline gap-1.5">
                    <span @class(['text-ink-muted', 'font-bold text-brand' => $row['emphasize']])>{{ $row['label'] }}</span>
                    <span class="font-bold tabular-nums text-ink">{{ $row['count'] }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
