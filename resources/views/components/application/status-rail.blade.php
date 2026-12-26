@if ($position === null)
    <div class="flex items-start gap-3 rounded-lg border border-danger-line bg-danger-surface px-4 py-3 text-danger-ink">
        <x-heroicon-o-x-circle class="mt-0.5 size-5 shrink-0 text-danger-icon" aria-hidden="true" />
        <div>
            <p class="text-sm font-bold">Lamaran tidak dilanjutkan</p>
            <p class="mt-0.5 text-sm">Pemberi kerja menolak lamaran ini. Anda dapat melamar lowongan lain yang cocok.</p>
        </div>
    </div>
@else
    <div class="space-y-3">
        <p class="text-sm font-bold text-ink">Tahapan seleksi lamaran</p>
        <ol class="grid gap-3 sm:grid-cols-4 sm:gap-2" aria-label="Tahapan seleksi lamaran">
            @foreach ($steps as $step)
                <li
                    @if ($stateOf($step) === 'current') aria-current="step" @endif
                    class="relative flex items-center gap-3 sm:flex-col sm:gap-2 sm:text-center"
                >
                    @if (! $loop->last)
                        <span
                            aria-hidden="true"
                            @class([
                                'absolute left-1/2 top-3.5 hidden h-0.5 w-full -translate-y-1/2 sm:block',
                                'bg-brand' => $stateOf($step) === 'completed',
                                'bg-line' => $stateOf($step) !== 'completed',
                            ])
                        ></span>
                    @endif

                    <span
                        aria-hidden="true"
                        @class([
                            'relative z-10 inline-flex size-7 shrink-0 items-center justify-center rounded-full border text-sm font-bold',
                            'border-brand bg-brand text-on-brand' => $stateOf($step) === 'current',
                            'border-brand bg-brand-soft text-brand' => $stateOf($step) === 'completed',
                            'border-line-strong bg-surface text-ink-muted' => $stateOf($step) === 'upcoming',
                        ])
                    >
                        @if ($stateOf($step) === 'completed')
                            <x-heroicon-o-check class="size-4 shrink-0" />
                        @else
                            {{ $loop->iteration }}
                        @endif
                    </span>

                    <span
                        @class([
                            'text-sm text-ink-muted',
                            'font-bold text-ink' => $stateOf($step) !== 'upcoming',
                        ])
                    >{{ $step->label() }}</span>
                </li>
            @endforeach
        </ol>
    </div>
@endif
