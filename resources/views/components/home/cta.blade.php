<section
    id="mulai"
    aria-labelledby="mulai-heading"
    data-surface="brand"
    class="bg-brand text-on-brand"
>
    <div class="mx-auto w-full max-w-6xl px-4 py-20 sm:px-6 md:py-24">
        <div class="mx-auto flex max-w-2xl flex-col items-center text-center">
            <span class="block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>

            <h2
                id="mulai-heading"
                class="mt-6 text-3xl font-bold leading-tight text-on-brand sm:text-4xl"
            >
                {{ __('home.cta.heading') }}
            </h2>

            <p class="mt-4 max-w-xl text-base leading-relaxed text-on-brand/90 sm:text-lg">
                {{ __('home.cta.description') }}
            </p>

            <div class="mt-8 flex w-full flex-col items-center justify-center gap-3 sm:w-auto sm:flex-row sm:gap-4">
                @guest
                    <x-ui.button
                        :href="route('register')"
                        size="lg"
                        variant="accent"
                        class="w-full px-8 sm:w-auto"
                    >
                        <x-heroicon-o-user-plus class="size-5 shrink-0" aria-hidden="true" />
                        {{ __('home.cta.primary') }}
                    </x-ui.button>

                    <a
                        href="{{ route('login') }}"
                        class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-lg border border-on-brand/50 px-8 text-lg font-bold text-on-brand transition-colors hover:border-on-brand hover:bg-on-brand/10 sm:w-auto"
                    >
                        <x-heroicon-o-arrow-right-on-rectangle class="size-5 shrink-0" aria-hidden="true" />
                        {{ __('home.cta.secondary') }}
                    </a>
                @endguest

                @auth
                    <x-ui.button
                        :href="route('profile.edit')"
                        size="lg"
                        variant="accent"
                        class="w-full px-8 sm:w-auto"
                    >
                        <x-heroicon-o-user class="size-5 shrink-0" aria-hidden="true" />
                        {{ __('home.hero.profile_link') }}
                    </x-ui.button>
                @endauth
            </div>

            <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-on-brand/90">
                @foreach (__('home.cta.points') as $point)
                    <li class="inline-flex items-center gap-2">
                        <x-heroicon-o-check class="size-4 shrink-0 text-accent" aria-hidden="true" />
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
