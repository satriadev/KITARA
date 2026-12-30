<div x-data="accessibilityPanel" {{ $attributes->merge(['class' => 'relative']) }}>
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="accessibility-panel-region"
        class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-line-strong bg-surface px-3 font-bold text-ink hover:bg-brand-soft"
    >
        <x-heroicon-o-adjustments-horizontal class="size-5" />
        <span class="sr-only md:not-sr-only">Aksesibilitas</span>
        <span :class="{ 'rotate-180': open }" class="inline-flex"><x-heroicon-o-chevron-down class="size-5" /></span>
    </button>

    <div
        id="accessibility-panel-region"
        x-show="open"
        x-cloak
        @keydown.escape.window="open = false"
        class="fixed inset-x-4 top-16 z-50 mx-auto mt-2 max-w-80 space-y-4 rounded-lg border border-line bg-surface p-4 shadow-lg md:absolute md:inset-x-auto md:right-4 md:top-auto md:w-80"
    >
        <div>
            <p class="font-bold text-ink">Ukuran teks</p>
            <div class="mt-2 flex gap-2">
                <button
                    type="button"
                    @click="setTextSize('md')"
                    :aria-pressed="(textSize === 'md').toString()"
                    :class="{
                        'border-brand bg-brand text-on-brand': textSize === 'md',
                        'border-line-strong bg-surface text-ink hover:bg-brand-soft': textSize !== 'md',
                    }"
                    class="min-h-11 flex-1 rounded-lg border px-2 font-bold"
                >Normal</button>
                <button
                    type="button"
                    @click="setTextSize('lg')"
                    :aria-pressed="(textSize === 'lg').toString()"
                    :class="{
                        'border-brand bg-brand text-on-brand': textSize === 'lg',
                        'border-line-strong bg-surface text-ink hover:bg-brand-soft': textSize !== 'lg',
                    }"
                    class="min-h-11 flex-1 rounded-lg border px-2 font-bold"
                >Besar</button>
                <button
                    type="button"
                    @click="setTextSize('xl')"
                    :aria-pressed="(textSize === 'xl').toString()"
                    :class="{
                        'border-brand bg-brand text-on-brand': textSize === 'xl',
                        'border-line-strong bg-surface text-ink hover:bg-brand-soft': textSize !== 'xl',
                    }"
                    class="min-h-11 flex-1 rounded-lg border px-2 font-bold"
                >Sangat besar</button>
            </div>
        </div>

        <div>
            <p class="font-bold text-ink">Kontras</p>
            <button
                type="button"
                @click="toggleContrast()"
                :aria-pressed="(contrast === 'high').toString()"
                :class="{
                    'border-brand bg-brand text-on-brand': contrast === 'high',
                    'border-line-strong bg-surface text-ink hover:bg-brand-soft': contrast !== 'high',
                }"
                class="mt-2 min-h-11 w-full rounded-lg border px-3 font-bold"
            >
                Kontras tinggi: <span x-text="contrast === 'high' ? 'aktif' : 'nonaktif'">nonaktif</span>
            </button>
        </div>
    </div>
</div>
