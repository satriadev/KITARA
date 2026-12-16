@props([
    'as' => 'div',
])
<{{ in_array($as, ['div', 'article', 'section'], true) ? $as : 'div' }}
    {{ $attributes->merge(['class' => 'rounded-lg border border-line bg-surface shadow-sm']) }}
>
    @isset($header)
        <div class="border-b border-line px-4 py-3">{{ $header }}</div>
    @endisset

    <div class="px-4 py-4">{{ $slot }}</div>

    @isset($footer)
        <div class="border-t border-line px-4 py-3">{{ $footer }}</div>
    @endisset
</{{ in_array($as, ['div', 'article', 'section'], true) ? $as : 'div' }}>
