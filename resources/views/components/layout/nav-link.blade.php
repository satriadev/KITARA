@props([
    'href',
    'active' => false,
    'warning' => false,
    'icon' => null,
])
<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge(['class' => 'inline-flex min-h-11 items-center gap-2 rounded-lg px-3 font-bold hover:bg-brand-soft '.($warning ? 'text-warning-ink' : 'text-ink').($active ? ' bg-brand-soft'.($warning ? '' : ' text-brand') : '')]) }}
>@if ($icon)<x-dynamic-component :component="$icon" class="size-5 shrink-0" aria-hidden="true" />@endif{{ $slot }}</a>
