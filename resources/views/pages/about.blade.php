<x-layout.app title="Tentang KITARA" :description="__('about.meta_description')">
    <section id="tentang" aria-labelledby="tentang-heading" class="bg-surface">
        <div class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 md:py-16">
            <h1 id="tentang-heading" class="text-3xl font-bold text-ink sm:text-4xl">
                {{ __('about.intro.heading') }}
            </h1>

            <div class="mt-4 max-w-prose space-y-4 text-lg leading-relaxed text-ink">
                @foreach (__('about.intro.paragraphs') as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <p class="mt-4">
                <a href="#teknis" class="inline-flex min-h-11 items-center font-bold text-brand underline-offset-4 hover:underline">
                    {{ __('about.intro.skip_to_tech') }}
                </a>
            </p>

            <x-about.toc class="mt-6" />
        </div>
    </section>

    <x-layout.section id="latar-belakang" :heading="__('about.background.heading')" variant="alt">
        <div class="mt-4 max-w-prose space-y-4 text-base leading-relaxed text-ink">
            @foreach (__('about.background.paragraphs') as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </x-layout.section>

    <x-layout.section id="yang-kami-bangun" :heading="__('about.features.heading')">
        <ul class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach (config('showcase.features') as $feature)
                <x-home.feature-card
                    :feature="$feature"
                    :item="__('home.features.items.'.$feature['key'])"
                    plain
                />
            @endforeach
        </ul>
    </x-layout.section>

    <x-layout.section id="nilai" :heading="__('about.values.heading')" variant="alt">
        <ul class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach (__('about.values.items') as $item)
                <x-about.value :title="$item['title']" :description="$item['description']" />
            @endforeach
        </ul>
    </x-layout.section>

    <x-layout.section id="aksesibilitas" :heading="__('about.accessibility.heading')">
        <p class="mt-4 max-w-prose text-base leading-relaxed text-ink">
            {{ __('about.accessibility.body') }}
        </p>

        @if (config('about.known_limitations'))
            <h3 class="mt-8 text-lg font-bold text-ink">{{ __('about.accessibility.limitations_heading') }}</h3>
            <ul class="mt-3 list-disc space-y-2 pl-6 marker:text-brand">
                @foreach (config('about.known_limitations') as $limitation)
                    <li class="max-w-prose text-base leading-relaxed text-ink">{{ $limitation }}</li>
                @endforeach
            </ul>
        @endif

        <p class="mt-6 max-w-prose text-base leading-relaxed text-ink">
            @if (config('about.contact_email'))
                {{ __('about.accessibility.closing') }}
                <a href="#kontak" class="font-bold text-brand underline-offset-4 hover:underline">{{ __('about.accessibility.contact_link') }}</a>.
            @else
                {{ __('about.accessibility.closing_no_contact') }}
            @endif
        </p>
    </x-layout.section>

    @include('about.trust-team')

    @include('about.technical')
</x-layout.app>
