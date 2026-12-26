@props([
    'routeName',
    'label',
    'statuses',
    'summary',
    'activeStatus' => null,
])

<nav aria-label="{{ $label }}">
    <ul class="flex flex-wrap gap-2">
        @foreach ([null, ...$statuses] as $status)
            <li>
                <a
                    href="{{ $status ? route($routeName, ['status' => $status->value]) : route($routeName) }}"
                    @if ($activeStatus === $status) aria-current="page" @endif
                    @class([
                        'inline-flex min-h-11 items-center gap-2 rounded-lg border px-3 text-sm font-bold transition-colors',
                        'border-brand bg-brand-soft text-brand' => $activeStatus === $status,
                        'border-line bg-surface text-ink hover:bg-surface-alt' => $activeStatus !== $status,
                    ])
                >
                    <span>{{ $status?->label() ?? 'Semua' }}</span>
                    <span @class([
                        'font-normal tabular-nums',
                        'text-brand' => $activeStatus === $status,
                        'text-ink-muted' => $activeStatus !== $status,
                    ])>{{ $status ? $summary->countFor($status) : $summary->total }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
