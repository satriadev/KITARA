@props([
    'event',
    'label' => 'Kebutuhan acara',
    'class' => 'mt-3 flex flex-wrap gap-1',
    'variant' => 'accent',
])
<ul {{ $attributes->merge(['class' => $class, 'aria-label' => $label]) }}>
    @foreach ($event->needs['types'] as $needType)
        <li>
            <x-ui.badge :variant="$variant">
                {{ \App\Enums\EventNeedType::from($needType)->label() }}
            </x-ui.badge>
        </li>
    @endforeach
</ul>
