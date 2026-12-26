<div
    x-show="activeTab === 'alphabet'"
    x-cloak
    id="tab-alphabet"
    role="tabpanel"
    aria-labelledby="tab-button-alphabet"
    class="space-y-8"
>
    <div class="grid gap-6 lg:grid-cols-3">
        <section aria-labelledby="alphabet-heading" class="space-y-5 lg:col-span-2">
            <div>
                <h2 id="alphabet-heading" class="text-2xl font-bold text-ink">Abjad jari</h2>
                <p class="mt-1 text-sm text-ink-muted">Pilih huruf untuk melihat bentuk BISINDO dan perbedaannya dengan SIBI.</p>
            </div>

            <div class="space-y-5 rounded-xl border border-line bg-surface p-5">
                <div class="grid grid-cols-6 gap-2 sm:grid-cols-9">
                    <template x-for="item in alphabetList" :key="item.letter">
                        <button
                            type="button"
                            @click="selectedLetter = item.letter"
                            :aria-pressed="selectedLetter === item.letter"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border text-base font-bold transition-colors"
                            :class="selectedLetter === item.letter ? 'border-brand bg-brand text-on-brand' : 'border-line bg-surface text-ink hover:border-brand hover:bg-brand-soft hover:text-brand'"
                        >
                            <span x-text="item.letter"></span>
                        </button>
                    </template>
                </div>

                <div class="space-y-3 border-t border-line pt-5">
                    <div>
                        <label for="practice-word" class="font-bold text-ink">Latihan eja nama</label>
                        <p id="practice-word-hint" class="mt-1 text-sm text-ink-muted">Ketik nama atau kata, lalu pilih huruf untuk melihat panduannya.</p>
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input
                            id="practice-word"
                            type="text"
                            x-model="practiceWord"
                            maxlength="15"
                            placeholder="Contoh: KITARA"
                            aria-describedby="practice-word-hint"
                            class="min-h-11 flex-1 rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink placeholder:text-ink-muted"
                        />
                        <button
                            type="button"
                            @click="practiceWord = 'KITARA'"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-line-strong bg-surface px-4 text-sm font-bold text-ink transition-colors hover:bg-surface-alt"
                        >Atur ulang</button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-ink-muted">Urutan huruf</span>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(charObj, idx) in getPracticeLetters()" :key="idx">
                                <button
                                    type="button"
                                    @click="selectedLetter = charObj.letter"
                                    :aria-label="'Pilih huruf ' + charObj.letter"
                                    :aria-pressed="selectedLetter === charObj.letter"
                                    class="inline-flex size-11 items-center justify-center rounded-lg border text-sm font-bold transition-colors"
                                    :class="selectedLetter === charObj.letter ? 'border-brand bg-brand text-on-brand' : 'border-line bg-surface text-ink hover:bg-brand-soft hover:text-brand'"
                                    x-text="charObj.letter"
                                ></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <aside aria-label="Detail huruf terpilih" class="space-y-4">
            <div class="space-y-4 rounded-xl border border-line bg-surface p-5">
                <div class="flex items-start justify-between gap-3 border-b border-line pb-4">
                    <div>
                        <p class="text-sm text-ink-muted">Huruf terpilih</p>
                        <p class="text-xl font-bold text-ink" x-text="'Huruf ' + getSelectedLetter().letter"></p>
                    </div>
                    <span
                        aria-hidden="true"
                        class="inline-flex size-16 shrink-0 items-center justify-center rounded-xl border border-brand/20 bg-brand-soft text-4xl font-bold text-brand"
                        x-text="getSelectedLetter().letter"
                    ></span>
                </div>

                <p class="text-sm text-ink-muted" x-text="getSelectedLetter().hands + ' tangan'"></p>

                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-ink">Bentuk BISINDO</h3>
                    <p class="text-sm leading-relaxed text-ink" x-text="getSelectedLetter().desc"></p>
                </div>

                <div class="space-y-1 rounded-lg bg-surface-alt p-3">
                    <h3 class="text-sm font-bold text-ink">Perbedaan dengan SIBI</h3>
                    <p class="text-sm leading-relaxed text-ink-muted" x-text="getSelectedLetter().sibiDiff"></p>
                </div>

                <div class="space-y-1 border-t border-line pt-4">
                    <h3 class="text-sm font-bold text-ink">Petunjuk visual</h3>
                    <ul class="list-disc space-y-1 pl-5 text-sm leading-relaxed text-ink-muted">
                        <li>Posisikan tangan di depan dada setinggi bahu.</li>
                        <li>Arahkan telapak tangan ke lawan bicara.</li>
                        <li>Pertahankan bentuk jari 1–2 detik saat mengeja nama.</li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>

    <x-learning.numbers-list />
</div>
