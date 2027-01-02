@props([
    'name',
    'initials',
    'role',
])

<li {{ $attributes->merge(['class' => 'h-full']) }}>
    <article class="flex h-full flex-col gap-4 rounded-xl border border-line bg-surface p-6 sm:p-8">
        <div class="flex items-center gap-4">
            <span
                class="flex size-14 shrink-0 items-center justify-center rounded-full border border-line bg-accent text-lg font-bold text-on-accent"
                aria-hidden="true"
            >{{ $initials }}</span>
            <div class="min-w-0">
                <h3 class="text-xl font-bold text-ink">{{ $name }}</h3>
                <p class="mt-1 text-base text-ink-muted">{{ $role }}</p>
            </div>
        </div>
    </article>
</li>
