@props([
    'full' => false,
])
<form method="post" action="{{ route('logout') }}" {{ $attributes->merge(['class' => '']) }}>
    @csrf
    <button
        type="submit"
        class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-danger px-3 font-bold text-white hover:bg-danger-hover {{ $full ? 'w-full justify-start text-left' : 'justify-center' }}"
    >
        <x-heroicon-o-arrow-right-on-rectangle class="size-5" aria-hidden="true" />
        Keluar
    </button>
</form>
