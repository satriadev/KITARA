@props([
    'icon' => null,
    'title',
    'heading' => 'h2',
])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-2 px-4 py-10 text-center']) }}>
    @if ($icon)
        <x-dynamic-component
            :component="'heroicon-o-'.$icon"
            class="size-6 text-ink-muted"
        />
    @endif

    <{{ in_array($heading, ['h2', 'h3', 'p'], true) ? $heading : 'h2' }} class="text-xl font-bold text-ink">
        {{ $title }}
    </{{ in_array($heading, ['h2', 'h3', 'p'], true) ? $heading : 'h2' }}>

    <div class="max-w-prose text-ink-muted">{{ $slot }}</div>

    @isset($action)
        <div class="mt-2">{{ $action }}</div>
    @endisset
</div>
