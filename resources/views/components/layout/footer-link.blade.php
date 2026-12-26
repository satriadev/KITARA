@props([
    'href',
    'active' => false,
])
<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge(['class' => 'inline-flex min-h-11 items-center rounded-sm text-sm underline-offset-4 transition-colors duration-150 hover:text-white hover:underline sm:min-h-8 '.($active ? 'font-bold text-white underline decoration-accent decoration-2' : 'text-neutral-300 hover:decoration-white/70')]) }}
>{{ $slot }}</a>
