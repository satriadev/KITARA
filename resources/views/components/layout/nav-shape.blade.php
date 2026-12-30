@props([])
<svg
    {{ $attributes->merge(['class' => 'app-navbar-shape pointer-events-none absolute inset-x-0 top-0 h-[72px] w-full lg:h-20']) }}
    viewBox="0 0 1440 100"
    preserveAspectRatio="none"
    aria-hidden="true"
    focusable="false"
>
    <path
        class="fill-nav-surface"
        d="M0 0 H1440 V96 C1410 98 1380 100 1340 99 C1160 95 960 88 720 88 C480 88 280 95 100 99 C60 100 30 98 0 96 Z"
    />
</svg>
