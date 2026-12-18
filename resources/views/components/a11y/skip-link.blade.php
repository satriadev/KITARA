@props([
    'href' => '#main-content',
    'text' => 'Lewati ke konten utama',
])
<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-brand focus:px-4 focus:py-2 focus:font-bold focus:text-on-brand']) }}
>{{ $text }}</a>
