@props([
    'href',
    'active' => false,
    'warning' => false,
    'icon' => null,
])
<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge(['class' => 'inline-flex min-h-11 items-center gap-2 rounded-lg px-3 font-bold underline-offset-4 hover:bg-brand-soft hover:underline hover:decoration-brand hover:decoration-2 '.($active ? 'text-brand underline decoration-orange-500 decoration-2' : ($warning ? 'text-warning-ink' : 'text-ink'))]) }}
>@if ($icon)<x-dynamic-component :component="$icon" class="size-4 shrink-0" aria-hidden="true" />@endif{{ $slot }}</a>
