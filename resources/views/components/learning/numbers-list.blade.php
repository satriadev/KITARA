<section aria-labelledby="numbers-heading" class="space-y-4 rounded-xl border border-line bg-surface p-5 sm:p-6">
    <div>
        <h2 id="numbers-heading" class="text-xl font-bold text-ink">Isyarat angka 1–10</h2>
        <p class="mt-1 text-sm text-ink-muted">Umumnya memakai satu tangan dominan di depan dada.</p>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <template x-for="n in numbersList" :key="n.num">
            <div class="space-y-2 rounded-lg border border-line bg-surface-alt p-4">
                <div class="text-xl font-bold tabular-nums text-brand" x-text="n.num"></div>
                <p class="text-sm leading-relaxed text-ink" x-text="n.desc"></p>
            </div>
        </template>
    </div>
</section>
