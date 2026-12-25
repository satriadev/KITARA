@props([
    'name',
    'size' => 'md',
])
<span
    aria-hidden="true"
    {{ $attributes->merge([
        'class' => 'inline-flex shrink-0 items-center justify-center rounded-full bg-brand font-bold text-on-brand '
            .($size === 'sm' ? 'size-8 text-xs' : 'size-10 text-sm'),
    ]) }}
>{{ mb_strtoupper(mb_substr(trim($name), 0, 1)) }}</span>
