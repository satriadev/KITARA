@props([
    'item',
])
<x-layout.nav-link
    :href="$item['href']"
    :active="$item['active']"
    :warning="$item['warning']"
    :icon="$item['icon']"
    class="w-full"
>{{ $item['label'] }}</x-layout.nav-link>
