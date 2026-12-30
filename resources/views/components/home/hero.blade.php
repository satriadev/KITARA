<section id="hero" aria-labelledby="hero-heading" class="bg-surface">
    <div class="mx-auto grid w-full max-w-[1440px] items-center gap-10 px-4 py-12 sm:px-6 md:py-16 lg:min-h-[calc(100vh-4rem)] lg:grid-cols-2 lg:gap-0 lg:py-20 lg:pl-20 lg:pr-8">
        <div class="max-w-2xl">
            <h1 id="hero-heading" class="text-4xl font-bold leading-[1.35] text-brand md:text-5xl">
                {{ __('home.hero.headline_prefix') }}<span class="bg-accent px-3 text-on-accent">{{ __('home.hero.headline_highlight') }}</span>{{ __('home.hero.headline_suffix') }}
            </h1>

            <p class="mt-4 max-w-xl text-lg leading-relaxed text-ink md:text-xl">
                {{ __('home.hero.subheadline') }}
            </p>

            @guest
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <x-ui.button :href="route('register')" size="lg" class="min-h-14 px-8 text-xl">
                        <x-heroicon-o-user-plus class="size-5" aria-hidden="true" />
                        {{ __('home.hero.cta_primary') }}
                    </x-ui.button>
                    <x-ui.button :href="route('jobs.index')" variant="secondary" size="lg" class="min-h-14 px-8 text-xl">
                        <x-heroicon-o-briefcase class="size-5" aria-hidden="true" />
                        {{ __('home.hero.cta_secondary') }}
                    </x-ui.button>
                </div>
            @endguest

            @auth
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @foreach (config('showcase.hero_actions.'.auth()->user()->role->value, []) as $action)
                        <x-ui.button
                            :href="route($action['route'])"
                            :variant="$action['variant']"
                            size="lg"
                            class="min-h-14 px-8 text-xl"
                        >
                            <x-dynamic-component :component="'heroicon-o-'.$action['icon']" class="size-5" aria-hidden="true" />
                            {{ __('home.hero.actions.'.$action['key']) }}
                        </x-ui.button>
                    @endforeach
                </div>
            @endauth
        </div>

        <figure class="w-full lg:justify-self-end">
            <img
                src="{{ asset('images/view/welcome/hero.webp') }}"
                alt="{{ __('home.hero.illustration_alt') }}"
                width="650"
                height="464"
                fetchpriority="high"
                decoding="async"
                class="h-auto w-full max-w-[658px]"
            >
        </figure>
    </div>
</section>
