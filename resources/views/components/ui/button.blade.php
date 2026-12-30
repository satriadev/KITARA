@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'iconOnly' => false,
])
@if ($href && ! $disabled)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg font-bold '.match ($variant) { 'secondary' => 'bg-surface text-brand border border-line-strong hover:bg-brand-soft', 'accent' => 'bg-accent text-on-accent hover:bg-accent-hover', 'danger' => 'bg-danger text-white hover:bg-danger-hover', 'danger-ghost' => 'text-danger hover:bg-danger hover:text-white', 'ghost' => 'text-brand hover:bg-brand-soft', default => 'bg-brand text-on-brand hover:bg-brand-hover', }. ' '.($size === 'lg' ? 'min-h-12 px-6 text-lg' : ($iconOnly ? ($size === 'sm' ? 'min-h-8 w-8 px-0' : 'min-h-11 w-11 px-0') : ($size === 'sm' ? 'min-h-8 px-2 text-sm' : 'min-h-11 px-4')))]) }}
    >{{ $slot }}</a>
@elseif ($href && $disabled)
    <span
        aria-disabled="true"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-lg font-bold bg-neutral-200 text-neutral-700 cursor-not-allowed '.($size === 'lg' ? 'min-h-12 px-6 text-lg' : ($iconOnly ? ($size === 'sm' ? 'min-h-8 w-8 px-0' : 'min-h-11 w-11 px-0') : ($size === 'sm' ? 'min-h-8 px-2 text-sm' : 'min-h-11 px-4')))]) }}
    >{{ $slot }}</span>
@else
    <button
        type="{{ $type }}"
        @if ($disabled) disabled @endif
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-lg font-bold '.($disabled ? 'bg-neutral-200 text-neutral-700 cursor-not-allowed' : 'cursor-pointer '.match ($variant) { 'secondary' => 'bg-surface text-brand border border-line-strong hover:bg-brand-soft', 'accent' => 'bg-accent text-on-accent hover:bg-accent-hover', 'danger' => 'bg-danger text-white hover:bg-danger-hover', 'danger-ghost' => 'text-danger hover:bg-danger hover:text-white', 'ghost' => 'text-brand hover:bg-brand-soft', default => 'bg-brand text-on-brand hover:bg-brand-hover', }).' '.($size === 'lg' ? 'min-h-12 px-6 text-lg' : ($iconOnly ? ($size === 'sm' ? 'min-h-8 w-8 px-0' : 'min-h-11 w-11 px-0') : ($size === 'sm' ? 'min-h-8 px-2 text-sm' : 'min-h-11 px-4')))]) }}
    >{{ $slot }}</button>
@endif
