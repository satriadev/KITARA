@props([
    'rows',
])

<div class="mt-4 overflow-x-auto">
    <table class="w-full border-collapse text-left text-base">
        <caption class="sr-only">{{ __('about.tech.table_caption') }}</caption>
        <thead>
            <tr class="border-b border-line-strong">
                <th scope="col" class="py-2 pr-4 font-bold text-ink">{{ __('about.tech.table_headers.layer') }}</th>
                <th scope="col" class="py-2 font-bold text-ink">{{ __('about.tech.table_headers.tech') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr class="border-b border-line">
                    <th scope="row" class="py-2 pr-4 font-bold text-ink">{{ $row['layer'] }}</th>
                    <td class="py-2 text-ink-muted">{{ $row['value'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
