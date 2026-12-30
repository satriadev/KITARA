@props([
    'scoredJob',
    'isApplicant' => false,
])
<aside aria-labelledby="apply-heading" class="rounded-xl border border-line bg-surface shadow-sm lg:sticky lg:top-24">
    <div class="flex items-start justify-between gap-4 border-b border-line p-5 md:p-6">
        <div class="min-w-0">
            <h2 id="apply-heading" class="text-xl font-bold text-ink">Lamar Pekerjaan Ini</h2>
            <p class="mt-1 text-sm text-ink-muted">{{ $scoredJob->job->title }}</p>
        </div>
        @if ($scoredJob->match !== null)
            <span class="shrink-0">
                <x-job.match-badge :percentage="$scoredJob->match->percentage" />
            </span>
        @endif
    </div>

    @if ($isApplicant)
        <form method="post" action="{{ route('jobs.apply', $scoredJob->job) }}" class="space-y-5 p-5 md:p-6">
            @csrf

            <x-form.field name="message" label="Pesan Lamaran (Opsional)" hint="Sampaikan singkat relevansi pengalaman Anda.">
                <x-ui.textarea name="message" rows="4" :maxlength="2000" />
            </x-form.field>

            <div class="space-y-2 border-t border-line pt-5">
                <h3 class="text-sm font-bold text-ink">Kirim CV atau portofolio</h3>
                <p class="text-sm text-ink-muted">
                    KITARA tidak menerima unggahan berkas. Kirim PDF langsung ke email pemberi kerja:
                </p>
                <a
                    href="mailto:{{ $scoredJob->job->employer->email }}?subject={{ rawurlencode('Lamaran: '.$scoredJob->job->title) }}"
                    class="inline-flex min-h-11 items-center gap-2 break-all text-sm font-bold text-brand underline hover:text-brand-hover"
                >
                    <x-heroicon-o-envelope class="size-4 shrink-0" aria-hidden="true" />
                    <span>{{ $scoredJob->job->employer->email }}</span>
                </a>
            </div>

            <x-ui.button type="submit" variant="primary" class="w-full">Kirim Lamaran</x-ui.button>
        </form>
    @else
        <div class="p-5 md:p-6">
            <x-ui.alert variant="info">
                Hanya akun pelamar yang dapat melamar.
            </x-ui.alert>
        </div>
    @endif
</aside>
