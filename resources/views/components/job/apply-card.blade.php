@props([
    'scoredJob',
    'isApplicant' => false,
])
<aside aria-labelledby="apply-heading" class="overflow-hidden rounded-xl border border-line bg-surface shadow-sm lg:sticky lg:top-24">
    <div class="h-1.5 w-full bg-linear-to-r from-brand to-accent" aria-hidden="true"></div>

    <div class="space-y-4 p-5 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 id="apply-heading" class="text-xl font-bold text-ink">Lamar Pekerjaan Ini</h2>
            @if ($scoredJob->match !== null)
                <span class="shrink-0">
                    <x-job.match-badge :percentage="$scoredJob->match->percentage" />
                </span>
            @endif
        </div>

        <p class="text-sm text-ink-muted">
            Kirim lamaran Anda untuk <span class="font-bold text-ink">{{ $scoredJob->job->title }}</span>.
        </p>

        @if ($isApplicant)
            <form method="post" action="{{ route('jobs.apply', $scoredJob->job) }}" class="space-y-4">
                @csrf

                <x-form.field
                    name="message"
                    label="Pesan Lamaran (Opsional)"
                    hint="Sampaikan singkat relevansi pengalaman Anda."
                >
                    <x-ui.textarea
                        name="message"
                        rows="4"
                        :maxlength="2000"
                        placeholder="Sampaikan singkat relevansi pengalaman Anda…"
                    />
                </x-form.field>

                <div class="space-y-2 border-t border-line pt-4">
                    <h3 class="text-sm font-bold text-ink">Dokumen &amp; Lampiran (CV)</h3>

                    <div class="rounded-lg border border-line bg-surface-alt p-3 text-sm">
                        <div class="flex items-start gap-2.5">
                            <x-heroicon-o-paper-clip class="mt-0.5 size-5 shrink-0 text-brand" aria-hidden="true" />
                            <div class="min-w-0 space-y-1">
                                <p class="font-bold text-ink">Kirim CV / Portofolio (PDF) melalui email</p>
                                <p class="text-ink-muted">
                                    Kirim berkas CV Anda langsung ke email pemberi kerja:
                                </p>
                                <a
                                    href="mailto:{{ $scoredJob->job->employer->email }}?subject={{ rawurlencode('Lamaran: '.$scoredJob->job->title) }}"
                                    class="inline-flex min-h-11 items-center gap-1.5 break-all font-bold text-brand underline hover:text-brand-hover"
                                >
                                    <x-heroicon-o-envelope class="size-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $scoredJob->job->employer->email }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <x-ui.button type="submit" variant="primary" class="w-full">
                    <span>Kirim Lamaran</span>
                    <x-heroicon-o-arrow-right class="size-5 shrink-0" aria-hidden="true" />
                </x-ui.button>
            </form>

            <p class="flex items-start gap-2 border-t border-line pt-3 text-xs text-ink-muted">
                <x-heroicon-o-lock-closed class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                <span>Lamaran diproses secara aman &amp; inklusif oleh {{ $scoredJob->job->employer->name }}.</span>
            </p>
        @else
            <x-ui.alert variant="info">
                Hanya akun pelamar yang dapat melamar.
            </x-ui.alert>
        @endif
    </div>
</aside>
