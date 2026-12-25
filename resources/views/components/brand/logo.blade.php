@props([
    'variant' => 'right',
    'alt' => 'KITARA',
])
<img
    src="{{ asset(match ($variant) { 'mark' => 'images/brand/logo.svg', 'white' => 'images/brand/logo_white.svg', 'right-white' => 'images/brand/logo_txt_right_white.svg', 'down' => 'images/brand/logo_txt_down.svg', default => 'images/brand/logo_txt_right.svg', }) }}"
    alt="{{ $variant === 'mark' ? '' : $alt }}"
    {{ $attributes->merge(['class' => 'w-auto']) }}
>
