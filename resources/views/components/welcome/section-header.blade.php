@props([
    'id',
    'intro',
])

<div class="grid gap-4 md:grid-cols-12 md:items-end md:gap-8">
    <h2 id="{{ $id }}" class="text-2xl font-bold tracking-tight text-ink sm:text-3xl md:col-span-7">
        {{ $slot }}
    </h2>
    <p class="text-base leading-relaxed text-ink-muted md:col-span-5">
        {{ $intro }}
    </p>
</div>
