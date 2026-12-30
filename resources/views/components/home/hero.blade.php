<section id="hero" aria-labelledby="hero-heading" class="bg-brand-soft">
    <div class="mx-auto grid w-full max-w-6xl gap-10 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-2 lg:items-center">
        <div class="max-w-xl">
            <h1 id="hero-heading" class="text-3xl font-bold text-ink md:text-4xl">
                {{ __('home.hero.headline') }}
            </h1>

            <p class="mt-4 max-w-prose text-lg leading-relaxed text-ink-muted">
                {{ __('home.hero.subheadline') }}
            </p>

            @guest
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-ui.button :href="route('register')" size="lg">
                        {{ __('home.hero.cta_primary') }}
                    </x-ui.button>
                    <x-ui.button :href="route('login')" variant="secondary" size="lg">
                        {{ __('home.hero.cta_secondary') }}
                    </x-ui.button>
                </div>

                <a href="#cara-kerja" class="mt-5 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline-offset-4 hover:underline">
                    {{ __('home.hero.cta_how_it_works') }}
                    <x-heroicon-o-arrow-down class="size-5" aria-hidden="true" />
                </a>
            @endguest

            @auth
                <div class="mt-8">
                    <x-ui.button :href="route('profile.edit')" variant="secondary" size="lg">
                        {{ __('home.hero.profile_link') }}
                    </x-ui.button>
                </div>
            @endauth
        </div>

        <div>
            {{ $slot }}
        </div>
    </div>
</section>
