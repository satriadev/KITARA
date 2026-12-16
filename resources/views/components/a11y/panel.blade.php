<div x-data="accessibilityPanel" {{ $attributes->merge(['class' => 'relative']) }}>
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="accessibility-panel-region"
        class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-line-strong bg-surface px-3 font-bold text-ink hover:bg-brand-soft"
    >
        <x-heroicon-o-adjustments-horizontal class="size-5" />
        <span>Aksesibilitas</span>
        <span :class="{ 'rotate-180': open }" class="inline-flex"><x-heroicon-o-chevron-down class="size-5" /></span>
    </button>

    <div
        id="accessibility-panel-region"
        x-show="open"
        x-cloak
        @keydown.escape.window="open = false"
        class="absolute right-4 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] space-y-4 rounded-lg border border-line bg-surface p-4 shadow-lg"
    >
        <div>
            <p class="font-bold text-ink">Ukuran teks</p>
            <div class="mt-2 flex gap-2">
                <button
                    type="button"
                    @click="setTextSize('md')"
                    :aria-pressed="(textSize === 'md').toString()"
                    :class="{ 'bg-brand text-on-brand border-brand': textSize === 'md' }"
                    class="min-h-11 flex-1 rounded-lg border border-line-strong bg-surface px-2 font-bold text-ink hover:bg-brand-soft"
                >Normal</button>
                <button
                    type="button"
                    @click="setTextSize('lg')"
                    :aria-pressed="(textSize === 'lg').toString()"
                    :class="{ 'bg-brand text-on-brand border-brand': textSize === 'lg' }"
                    class="min-h-11 flex-1 rounded-lg border border-line-strong bg-surface px-2 font-bold text-ink hover:bg-brand-soft"
                >Besar</button>
                <button
                    type="button"
                    @click="setTextSize('xl')"
                    :aria-pressed="(textSize === 'xl').toString()"
                    :class="{ 'bg-brand text-on-brand border-brand': textSize === 'xl' }"
                    class="min-h-11 flex-1 rounded-lg border border-line-strong bg-surface px-2 font-bold text-ink hover:bg-brand-soft"
                >Terbesar</button>
            </div>
        </div>

        <div>
            <p class="font-bold text-ink">Kontras</p>
            <button
                type="button"
                @click="toggleContrast()"
                :aria-pressed="(contrast === 'high').toString()"
                :class="{ 'bg-brand text-on-brand border-brand': contrast === 'high' }"
                class="mt-2 min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 font-bold text-ink hover:bg-brand-soft"
            >
                Kontras tinggi: <span x-text="contrast === 'high' ? 'aktif' : 'nonaktif'">nonaktif</span>
            </button>
        </div>
    </div>
</div>
