@props([
    'percentage',
])
<x-ui.badge
    :variant="match (true) { $percentage >= 100 => 'success', $percentage >= 50 => 'brand', $percentage > 0 => 'warning', default => 'danger' }"
>
    Kecocokan {{ $percentage }}%
</x-ui.badge>
