@props([
    'heading' => 'Lanjutkan perjalanan menuju dunia yang setara',
    'illustration' => 'images/view/login.webp',
    'illustrationAlt' => 'Ilustrasi untuk halaman masuk KITARA',
])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-4 rounded-t-[2.5rem] bg-brand px-2 py-12 lg:order-1 lg:rounded-r-[7rem] lg:rounded-t-none lg:px-4 xl:px-6']) }}>
    <x-brand.logo variant="right-white" alt="KITARA" class="h-14 w-auto lg:h-16" />
    <p class="max-w-xl text-left text-base leading-snug text-on-brand sm:text-lg lg:text-xl">
        {{ $heading }}
    </p>
    <img
        src="{{ asset($illustration) }}"
        alt="{{ $illustrationAlt }}"
        width="889"
        height="501"
        loading="lazy"
        class="w-full max-w-lg lg:max-w-xl"
    >
</div>
