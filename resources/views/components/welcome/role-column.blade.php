@props([
    'eyebrow',
    'title',
    'items',
    'action',
    'href',
    'variant' => 'secondary',
    'first' => false,
])

<div {{ $attributes->class([
    'flex flex-col',
    'border-t border-line pt-8 lg:border-l lg:border-t-0 lg:border-line lg:pl-8 lg:pt-0' => ! $first,
]) }}>
    <p class="text-sm text-ink-muted">{{ $eyebrow }}</p>
    <h3 class="mt-2 text-xl font-bold text-ink">{{ $title }}</h3>
    <p class="mt-3 text-base leading-relaxed text-ink-muted">{{ $slot }}</p>

    <ul class="mt-5 space-y-2 text-base leading-relaxed text-ink">
        @foreach ($items as $item)
            <li class="flex items-start gap-2">
                <x-heroicon-o-check class="mt-1 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                <span>{{ $item }}</span>
            </li>
        @endforeach
    </ul>

    <div class="mt-8 pt-2 lg:mt-auto">
        <x-ui.button :href="$href" :variant="$variant" size="lg" class="w-full justify-center">
            {{ $action }}
        </x-ui.button>
    </div>
</div>
