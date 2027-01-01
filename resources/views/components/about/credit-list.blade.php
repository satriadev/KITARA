@props([
    'credits',
])

<div class="mt-6 space-y-8">
    @foreach (['fonts', 'icons', 'images', 'references'] as $group)
        @if (! empty($credits[$group] ?? []))
            <div>
                <h3 class="text-lg font-bold text-ink">{{ __('about.credits.groups.'.$group) }}</h3>
                <ul class="mt-3 space-y-2">
                    @foreach ($credits[$group] as $credit)
                        <li class="max-w-prose text-base leading-relaxed text-ink">
                            <span class="font-bold">{{ $credit['name'] ?? $credit['title'] ?? '' }}</span>
                            @if (! empty($credit['author']))
                                — {{ $credit['author'] }}
                            @endif
                            @if (! empty($credit['license']))
                                ({{ $credit['license'] }})
                            @endif
                            @if (! empty($credit['source']) || ! empty($credit['url']))
                                <a
                                    href="{{ $credit['source'] ?? $credit['url'] }}"
                                    rel="noopener noreferrer"
                                    class="font-bold text-brand underline-offset-4 hover:underline"
                                >{{ __('about.credits.source_link') }}</a>
                                <span class="text-ink-muted">({{ __('about.external') }})</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endforeach
</div>
