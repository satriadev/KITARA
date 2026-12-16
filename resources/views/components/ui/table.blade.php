@props([
    'caption',
    'columns',
])
<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="w-full border-collapse text-left">
        <caption class="sr-only">{{ $caption }}</caption>
        <thead>
            <tr class="border-b border-line-strong">
                @foreach ($columns as $column)
                    <th scope="col" class="px-3 py-2 font-bold text-ink">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-line">
            {{ $slot }}
        </tbody>
    </table>
</div>
