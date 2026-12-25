<div x-data="navDropdown" @click.outside="close()" {{ $attributes->merge(['class' => 'relative']) }}>
    <button
        type="button"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-haspopup="true"
        aria-controls="account-menu"
        aria-label="Menu pengaturan akun"
        :class="open ? 'border-brand bg-brand-soft text-brand' : 'border-line-strong bg-surface text-ink hover:bg-brand-soft'"
        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border"
    >
        <x-heroicon-o-cog-6-tooth class="size-5" aria-hidden="true" />
    </button>

    <div
        id="account-menu"
        x-show="open"
        x-cloak
        @keydown.escape.window="close()"
        class="absolute right-0 top-full z-50 mt-2 w-52 rounded-lg border border-line bg-surface p-2 shadow-lg"
    >
        <nav aria-label="Menu pengaturan akun" class="flex flex-col">
            <x-layout.nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')" icon="heroicon-o-user" class="w-full">Profil</x-layout.nav-link>
            <x-layout.logout-button full />
        </nav>
    </div>
</div>
