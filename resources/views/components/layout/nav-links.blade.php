@if ($mobile)
    <div class="flex flex-col gap-1">
        @foreach ($primary as $item)
            <x-layout.nav-menu-item :item="$item" />
        @endforeach

        @if ($overflow !== [])
            <div class="mt-2 border-t border-line pt-2">
                <p class="px-3 pb-1 text-sm font-bold text-ink-muted">{{ $overflowLabel }}</p>
                @foreach ($overflow as $item)
                    <x-layout.nav-menu-item :item="$item" />
                @endforeach
            </div>
        @endif

        @auth
            <div class="mt-2 border-t border-line pt-2">
                <x-layout.nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')" icon="heroicon-o-user" class="w-full">Profil</x-layout.nav-link>
                <x-layout.logout-button full class="mt-1" />
            </div>
        @else
            <div class="mt-2 border-t border-line pt-2">
                <x-layout.nav-link href="{{ route('login') }}" :active="request()->routeIs('login')" icon="heroicon-o-arrow-right-on-rectangle" class="w-full">Masuk</x-layout.nav-link>
            </div>
        @endauth
    </div>
@else
    @foreach ($primary as $item)
        <x-layout.nav-link
            :href="$item['href']"
            :active="$item['active']"
            :warning="$item['warning']"
        >{{ $item['label'] }}</x-layout.nav-link>
    @endforeach

    @if ($overflow !== [])
        <div x-data="navDropdown" @click.outside="close()" @keydown.escape.window="close()" class="relative">
            <button
                type="button"
                @click="toggle()"
                :aria-expanded="open.toString()"
                aria-haspopup="true"
                aria-controls="nav-overflow-menu"
                class="inline-flex min-h-11 items-center gap-1 rounded-lg px-3 font-bold underline-offset-4 hover:bg-brand-soft hover:underline hover:decoration-brand hover:decoration-2 {{ $overflowActive ? 'text-brand underline decoration-orange-500 decoration-2' : 'text-ink' }}"
            >
                {{ $overflowLabel }}
                <x-heroicon-o-chevron-down class="size-4 shrink-0 transition-transform" x-bind:class="open ? 'rotate-180' : ''" aria-hidden="true" />
            </button>

            <div
                id="nav-overflow-menu"
                x-show="open"
                x-cloak
                class="absolute left-0 top-full z-50 mt-2 w-64 rounded-lg border border-line bg-surface p-2 shadow-lg"
            >
                <nav aria-label="{{ $overflowLabel }}" class="flex flex-col gap-1">
                    @foreach ($overflow as $item)
                        <x-layout.nav-menu-item :item="$item" />
                    @endforeach
                </nav>
            </div>
        </div>
    @endif
@endif
