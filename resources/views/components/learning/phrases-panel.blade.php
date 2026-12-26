<div
    x-show="activeTab === 'phrases'"
    x-cloak
    id="tab-phrases"
    role="tabpanel"
    aria-labelledby="tab-button-phrases"
    class="space-y-6"
>
    <div>
        <h2 class="text-2xl font-bold text-ink">Frasa harian</h2>
        <p class="mt-1 text-sm text-ink-muted">Pilih kategori untuk melihat isyarat yang sering dipakai.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <span class="mr-1 text-sm text-ink-muted">Kategori</span>
        <x-learning.filter-button model="phraseCategory" value="all" label="Semua" />
        <x-learning.filter-button model="phraseCategory" value="greetings" label="Salam & sapaan" />
        <x-learning.filter-button model="phraseCategory" value="polite" label="Ungkapan sopan" />
        <x-learning.filter-button model="phraseCategory" value="common" label="Perkenalan" />
        <x-learning.filter-button model="phraseCategory" value="workplace" label="Dunia kerja" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <template x-for="(phrase, idx) in getFilteredPhrases()" :key="idx">
            <article class="flex flex-col space-y-3 rounded-xl border border-line bg-surface p-5">
                <p class="text-sm text-ink-muted" x-text="categoryLabel(phrase.category)"></p>
                <h3 class="text-xl font-bold text-ink" x-text="phrase.title"></h3>
                <p class="flex-1 text-sm leading-relaxed text-ink" x-text="phrase.desc"></p>
                <p class="border-t border-line pt-3 text-sm leading-relaxed text-ink-muted">
                    <span class="font-bold text-ink">Ekspresi:</span>
                    <span x-text="phrase.expression"></span>
                </p>
            </article>
        </template>
    </div>
</div>
