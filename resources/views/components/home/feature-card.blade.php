@props([
    'feature',
    'item',
])

<li {{ $attributes->merge(['class' => 'h-full']) }}>
    <x-ui.modal
        :id="'fitur-'.$feature['key']"
        :title="$item['title']"
        size="lg"
        :full-height="true"
    >
        <x-slot:trigger>
            <article class="group relative flex h-full w-full flex-col gap-5 rounded-lg border border-line bg-surface p-6 transition-colors hover:border-brand focus-within:border-brand sm:flex-row sm:items-start sm:p-8">
                <span
                    class="inline-flex size-12 shrink-0 items-center justify-center text-ink transition-colors group-hover:text-brand"
                    aria-hidden="true"
                >
                    <x-dynamic-component :component="'heroicon-o-'.$feature['icon']" class="size-6" />
                </span>

                <div class="min-w-0 flex-1">
                    <h3 class="text-xl font-bold text-ink">
                        <button
                            type="button"
                            aria-haspopup="dialog"
                            class="cursor-pointer text-left underline-offset-4 after:absolute after:inset-0 after:rounded-lg after:content-[''] group-hover:underline"
                        >
                            {{ $item['title'] }}
                            <span class="sr-only">, buka penjelasan</span>
                        </button>
                    </h3>

                    <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-muted">
                        {{ $item['description'] }}
                    </p>

                    <span
                        class="mt-4 inline-flex items-center gap-2 font-bold text-brand group-hover:underline"
                        aria-hidden="true"
                    >
                        {{ __('home.features.open_label') }}
                        <x-heroicon-o-arrow-right class="size-5" />
                    </span>
                </div>
            </article>
        </x-slot:trigger>

        <div class="space-y-5">
            <figure class="overflow-hidden rounded-lg border border-line bg-brand-soft">
                <img
                    src="{{ asset($item['image']) }}"
                    alt="{{ $item['image_alt'] }}"
                    width="{{ $item['image_width'] }}"
                    height="{{ $item['image_height'] }}"
                    loading="lazy"
                    decoding="async"
                    class="h-auto w-full"
                >
            </figure>

            <p class="max-w-prose text-base leading-relaxed text-ink">
                {{ $item['detail'] }}
            </p>

            <div class="flex flex-wrap gap-3">
                <x-ui.button :href="route($feature['route'])">
                    {{ $item['cta'] }}
                    <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                </x-ui.button>

                @if (! empty($feature['secondary_route']))
                    <x-ui.button :href="route($feature['secondary_route'])" variant="secondary">
                        {{ $item['cta_secondary'] }}
                    </x-ui.button>
                @endif
            </div>
        </div>
    </x-ui.modal>
</li>
