@props([
    'action',
    'label' => 'Filter',
])
<form
    method="get"
    action="{{ $action }}"
    role="search"
    aria-label="{{ $label }}"
    {{ $attributes->merge(['class' => 'flex flex-wrap items-end gap-3']) }}
>
    {{ $slot }}

    <x-ui.button type="submit" variant="secondary">Terapkan Filter</x-ui.button>
</form>
