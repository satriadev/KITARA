@props([
    'variant' => 'right',
    'alt' => 'KITARA',
])
<img
    src="{{ asset(match ($variant) { 'mark' => 'images/brand/logo.svg', 'white' => 'images/brand/logo-white.svg', 'right-white' => 'images/brand/logo-text-right-white.svg', 'down' => 'images/brand/logo-text-down.svg', default => 'images/brand/logo-text-right.svg', }) }}"
    alt="{{ $variant === 'mark' ? '' : $alt }}"
    {{ $attributes->merge(['class' => 'w-auto']) }}
>
