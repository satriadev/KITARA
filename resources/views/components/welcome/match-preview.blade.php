<aside aria-label="Contoh pratinjau lowongan dan skor kecocokan" class="rounded-lg border border-line bg-surface shadow-sm">
    <div class="border-b border-line px-5 py-4">
        <p class="text-sm text-ink-muted">Contoh pratinjau lowongan</p>
        <p class="mt-1 text-lg font-bold text-ink">Staf Administrasi</p>
        <p class="mt-1 text-sm text-ink-muted">PT Sinar Inklusif &middot; Jakarta Selatan &middot; Hybrid</p>
    </div>

    <div class="space-y-5 px-5 py-5">
        <div class="flex flex-wrap items-end justify-between gap-x-4 gap-y-2">
            <div>
                <p class="text-sm text-ink-muted">Kecocokan keahlian</p>
                <p class="mt-1 text-5xl font-bold leading-none tabular-nums text-ink">57<span class="text-2xl">%</span></p>
            </div>
            <div class="text-right text-sm">
                <p class="font-bold text-ink">Bobot cocok 4 dari 7</p>
                <p class="mt-1 text-ink-muted">Wajib 3 &middot; Pelengkap 1</p>
            </div>
        </div>

        <div class="flex gap-1" aria-hidden="true">
            @foreach (range(1, 7) as $step)
                <span class="h-2 flex-1 rounded-sm {{ $step <= 4 ? 'bg-brand' : 'bg-neutral-200' }}"></span>
            @endforeach
        </div>

        <ul class="border-t border-line">
            <li class="flex flex-wrap items-center gap-x-3 gap-y-1 border-b border-line py-3">
                <x-heroicon-o-check class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                <span class="flex-1 text-base font-bold text-ink">Microsoft Excel</span>
                <span class="text-sm text-ink-muted">Wajib &middot; +3</span>
            </li>
            <li class="flex flex-wrap items-center gap-x-3 gap-y-1 border-b border-line py-3">
                <x-heroicon-o-check class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                <span class="flex-1 text-base font-bold text-ink">Komunikasi Tulis</span>
                <span class="text-sm text-ink-muted">Pelengkap &middot; +1</span>
            </li>
            <li class="flex flex-wrap items-center gap-x-3 gap-y-1 py-3">
                <x-heroicon-o-x-mark class="size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                <span class="flex-1 text-base font-bold text-ink">Entri Data</span>
                <span class="text-sm text-ink-muted">Wajib &middot; belum ada</span>
            </li>
        </ul>

        <div class="flex items-start gap-3 rounded-lg border border-line bg-surface-alt p-4">
            <x-heroicon-o-academic-cap class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
            <div>
                <p class="text-sm text-ink-muted">Saran pelatihan untuk Entri Data</p>
                <p class="mt-1 text-base font-bold text-ink">Excel Dasar untuk Pekerjaan Administrasi</p>
            </div>
        </div>

        <ul class="flex flex-wrap gap-x-5 gap-y-2 border-t border-line pt-4 text-sm text-ink-muted">
            <li class="flex items-center gap-2">
                <x-heroicon-o-check-circle class="size-5 shrink-0" aria-hidden="true" />
                Akses kursi roda
            </li>
            <li class="flex items-center gap-2">
                <x-heroicon-o-check-circle class="size-5 shrink-0" aria-hidden="true" />
                Instruksi kerja tertulis
            </li>
        </ul>
    </div>
</aside>
