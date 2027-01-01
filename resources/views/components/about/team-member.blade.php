@props([
    'name',
    'role',
])

<li class="rounded-lg border border-line bg-surface-alt p-4">
    <p class="font-bold text-ink">{{ $name }}</p>
    <p class="text-base text-ink-muted">{{ $role }}</p>
</li>
