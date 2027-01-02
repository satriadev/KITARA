<x-layout.app title="Tentang KITARA" :description="__('about.meta_description')">
    <section id="tentang" aria-labelledby="tentang-heading" class="bg-surface">
        <div class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 md:py-16">
            <div class="grid gap-8 lg:grid-cols-[1fr_384px] lg:items-center">
                <div>
                    <h1 id="tentang-heading" class="text-3xl font-bold text-ink sm:text-4xl">
                        {{ __('about.intro.heading') }}
                    </h1>

                    <div class="mt-4 max-w-prose space-y-4 text-lg leading-relaxed text-ink">
                        @foreach (__('about.intro.paragraphs') as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <h2 class="mt-10 text-2xl font-bold text-ink">{{ __('about.background.heading') }}</h2>
                    <div class="mt-4 max-w-prose space-y-4 text-base leading-relaxed text-ink">
                        @foreach (__('about.background.paragraphs') as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-center">
                    <x-brand.logo variant="mark" class="h-auto w-full max-w-80" />
                </div>
            </div>

            <h2 class="mt-10 text-2xl font-bold text-ink">{{ __('about.features.heading') }}</h2>
            <ul class="mt-6 grid gap-6 md:grid-cols-2">
                @foreach (config('showcase.features') as $feature)
                    <x-home.feature-card
                        :feature="$feature"
                        :item="__('home.features.items.'.$feature['key'])"
                        plain
                    />
                @endforeach
            </ul>

            <h2 class="mt-10 text-2xl font-bold text-ink">{{ __('about.values.heading') }}</h2>
            <ul class="mt-6 grid gap-6 md:grid-cols-2">
                @foreach (__('about.values.items') as $item)
                    <x-about.value :title="$item['title']" :description="$item['description']" />
                @endforeach
            </ul>

            <h2 class="mt-10 text-2xl font-bold text-ink">{{ __('about.accessibility.heading') }}</h2>
            <p class="mt-4 max-w-prose text-base leading-relaxed text-ink">
                {{ __('about.accessibility.body') }}
            </p>

            <h2 class="mt-10 text-2xl font-bold text-ink">{{ __('about.trust.heading') }}</h2>
            <ul class="mt-6 space-y-3">
                @foreach (__('about.trust.items') as $item)
                    <li class="flex items-start gap-3">
                        <x-heroicon-o-shield-check class="mt-0.5 size-5 shrink-0 text-brand" aria-hidden="true" />
                        <p class="max-w-prose text-base leading-relaxed text-ink">{{ $item }}</p>
                    </li>
                @endforeach
            </ul>

            <p class="mt-6 flex flex-wrap gap-x-4 gap-y-2">
                <a href="{{ route('privacy') }}" class="inline-flex min-h-11 items-center font-bold text-brand underline-offset-4 hover:underline">
                    {{ __('about.trust.privacy_link') }}
                </a>
                <a href="{{ route('terms') }}" class="inline-flex min-h-11 items-center font-bold text-brand underline-offset-4 hover:underline">
                    {{ __('about.trust.terms_link') }}
                </a>
            </p>
        </div>
    </section>

    <section id="tim" aria-labelledby="tim-heading" class="bg-surface-alt">
        <div class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 md:py-16">
            <h2 id="tim-heading" class="text-2xl font-bold text-ink">
                {{ __('about.team.heading') }}
            </h2>

            <ul class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach (config('about.team') as $member)
                    <x-about.team-member
                        :name="$member['name']"
                        :initials="$member['initials']"
                        :role="$member['role']"
                    />
                @endforeach
            </ul>

            <div class="mt-6 rounded-xl border border-line bg-surface p-6 sm:p-8">
                <dl>
                    @if (config('about.repo_url'))
                        <div class="flex items-start gap-3">
                            <x-heroicon-o-code-bracket class="mt-0.5 size-5 shrink-0 text-brand" aria-hidden="true" />
                            <div class="min-w-0">
                                <dt class="text-sm font-bold text-ink-muted">{{ __('about.team.repo_label') }}</dt>
                                <dd class="mt-1 text-base text-ink">
                                    <a
                                        href="{{ config('about.repo_url') }}"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-11 items-center gap-1 break-all font-bold text-brand underline-offset-4 hover:underline"
                                    >
                                        {{ config('about.repo_url') }}
                                        <x-heroicon-o-arrow-top-right-on-square class="size-4 shrink-0" aria-hidden="true" />
                                        <span class="sr-only">({{ __('about.external') }})</span>
                                    </a>
                                </dd>
                            </div>
                        </div>
                    @endif
                </dl>
            </div>

            @if (config('about.demo_notice'))
                <x-ui.alert variant="info" class="mt-6">{{ __('about.team.demo_notice') }}</x-ui.alert>
            @endif
        </div>
    </section>
</x-layout.app>
