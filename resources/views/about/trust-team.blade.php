    <x-layout.section id="kepercayaan" :heading="__('about.trust.heading')" variant="alt">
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
    </x-layout.section>

    <x-layout.section id="tim" :heading="__('about.team.heading')">
        <p class="mt-3 max-w-prose text-base leading-relaxed text-ink">
            {{ __('about.team.intro') }}
        </p>

        <ul class="mt-6 grid gap-4 sm:grid-cols-2">
            @foreach (config('about.team') as $member)
                <x-about.team-member :name="$member['name']" :role="$member['role']" />
            @endforeach
        </ul>

        @if (config('about.institution'))
            <p class="mt-6 text-base text-ink">
                <span class="font-bold">{{ __('about.team.institution_label') }}</span>
                {{ config('about.institution') }}
            </p>
        @endif

        @if (config('about.demo_notice'))
            <x-ui.alert variant="info" class="mt-6">{{ __('about.team.demo_notice') }}</x-ui.alert>
        @endif
    </x-layout.section>

