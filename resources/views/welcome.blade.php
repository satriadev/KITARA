<x-layout.app
    title="Platform Kerja Inklusif"
    description="KITARA mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang setara."
    :fluid="true"
>
    <x-home.hero>
        <x-home.match-preview :preview="$preview" />
    </x-home.hero>

    <x-home.problem />
    <x-home.section
        id="cara-kerja"
        :heading="__('home.steps.heading')"
        :intro="__('home.steps.intro')"
    >
        <ol class="mt-10 grid gap-10 md:grid-cols-3">
            @foreach (__('home.steps.items') as $step)
                <x-home.step
                    :number="$loop->iteration"
                    :title="$step['title']"
                    :description="$step['description']"
                    :image="$step['image']"
                    :image-alt="$step['image_alt']"
                    :image-width="$step['image_width']"
                    :image-height="$step['image_height']"
                    :last="$loop->last"
                />
            @endforeach
        </ol>
    </x-home.section>
    <x-home.section id="fitur" :heading="__('home.features.heading')">
        <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $feature)
                <li>
                    <x-home.feature-card
                        :feature="$feature"
                        :title="__('home.features.items.'.$feature['key'].'.title')"
                        :description="__('home.features.items.'.$feature['key'].'.description')"
                        :badge-soon="__('home.features.badge_soon')"
                    />
                </li>
            @endforeach
        </ul>
    </x-home.section>
    <x-home.section
        id="aksesibilitas"
        :heading="__('home.accessibility.heading')"
        :intro="__('home.accessibility.intro')"
        variant="alt"
    >
        <div class="mt-8 grid gap-6 lg:grid-cols-2" x-data="a11yQuick">
            <div class="rounded-lg border border-line bg-surface p-6">
                <fieldset>
                    <legend class="font-bold text-ink">{{ __('home.accessibility.font_size_label') }}</legend>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach (['md' => 'normal', 'lg' => 'large', 'xl' => 'xlarge'] as $size => $sizeKey)
                            <button
                                type="button"
                                @click="setTextSize('{{ $size }}')"
                                :aria-pressed="(textSize === '{{ $size }}').toString()"
                                :class="textSize === '{{ $size }}' ? 'border-brand bg-brand text-on-brand' : 'border-line-strong bg-surface text-ink hover:bg-brand-soft'"
                                class="min-h-11 rounded-lg border px-4 font-bold"
                            >
                                {{ __('home.accessibility.font_sizes.'.$sizeKey) }}
                            </button>
                        @endforeach
                    </div>
                </fieldset>

                <div class="mt-6 border-t border-line pt-6">
                    <p class="font-bold text-ink">{{ __('home.accessibility.high_contrast_label') }}</p>
                    <button
                        type="button"
                        @click="toggleContrast()"
                        :aria-pressed="(contrast === 'high').toString()"
                        :class="contrast === 'high' ? 'border-brand bg-brand text-on-brand' : 'border-line-strong bg-surface text-ink hover:bg-brand-soft'"
                        class="mt-3 min-h-11 w-full rounded-lg border px-4 font-bold"
                    >
                        {{ __('home.accessibility.high_contrast_label') }}:
                        <span x-text="contrast === 'high' ? '{{ __('home.accessibility.active') }}' : '{{ __('home.accessibility.inactive') }}'">{{ __('home.accessibility.inactive') }}</span>
                    </button>
                </div>
            </div>

            <div class="rounded-lg border border-line bg-surface p-6">
                <p id="home-sample-text" class="max-w-prose text-lg leading-relaxed text-ink">
                    {{ __('home.accessibility.sample_text') }}
                </p>

                <div class="mt-6">
                    <x-a11y.speak-button
                        target="home-sample-text"
                        :unsupported="__('home.accessibility.unsupported_speech')"
                    />
                </div>
            </div>
        </div>
    </x-home.section>
    <x-home.section id="peran" :heading="__('home.roles.heading')">
        <ul class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach (__('home.roles.items') as $role)
                <li>
                    <x-home.role-card
                        :title="$role['title']"
                        :description="$role['description']"
                        :href="route('register')"
                        :cta="__('home.roles.cta')"
                    />
                </li>
            @endforeach
        </ul>
    </x-home.section>
    <x-home.section id="kepercayaan" :heading="__('home.trust.heading')" variant="alt">
        <ul class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach (__('home.trust.items') as $item)
                <li class="flex items-start gap-3">
                    <x-heroicon-o-shield-check class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                    <p class="max-w-prose text-base leading-relaxed text-ink">{{ $item }}</p>
                </li>
            @endforeach
        </ul>
    </x-home.section>
    <x-home.section id="mulai" :heading="__('home.cta.heading')" variant="brand">
        <div class="mt-6 flex flex-wrap gap-3">
            @guest
                <x-ui.button :href="route('register')" size="lg" variant="accent">
                    {{ __('home.cta.primary') }}
                </x-ui.button>
                <x-ui.button :href="route('login')" size="lg" variant="secondary">
                    {{ __('home.cta.secondary') }}
                </x-ui.button>
            @endguest

            @auth
                <x-ui.button :href="route('profile.edit')" size="lg" variant="accent">
                    {{ __('home.hero.profile_link') }}
                </x-ui.button>
            @endauth
        </div>
    </x-home.section>
</x-layout.app>
