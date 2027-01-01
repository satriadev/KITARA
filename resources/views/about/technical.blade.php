    <x-layout.section id="teknis" :heading="__('about.tech.heading')" variant="alt">
        <h3 class="mt-6 text-lg font-bold text-ink">{{ __('about.tech.flow_heading') }}</h3>
        <x-about.flow :steps="__('about.tech.flow')" />

        <h3 class="mt-10 text-lg font-bold text-ink">{{ __('about.tech.stack_heading') }}</h3>
        <x-about.tech-table :rows="config('about.tech')" />

        <h3 class="mt-10 text-lg font-bold text-ink">{{ __('about.tech.quality_heading') }}</h3>
        <ul class="mt-3 list-disc space-y-1 pl-6 marker:text-brand">
            <li>{{ __('about.tech.quality.method_lines', ['limit' => config('about.quality_limits.method_lines')]) }}</li>
            <li>{{ __('about.tech.quality.cyclomatic', ['limit' => config('about.quality_limits.cyclomatic')]) }}</li>
            <li>{{ __('about.tech.quality.nesting', ['limit' => config('about.quality_limits.nesting')]) }}</li>
            <li>{{ __('about.tech.quality.duplication_percent', ['limit' => config('about.quality_limits.duplication_percent')]) }}</li>
            <li>{{ __('about.tech.quality.no_suppressions') }}</li>
        </ul>

        @if (config('about.repo_url'))
            <p class="mt-8 max-w-prose text-base leading-relaxed text-ink">
                {{ __('about.tech.repo_label') }}
                <a
                    href="{{ config('about.repo_url') }}"
                    rel="noopener noreferrer"
                    class="font-bold text-brand underline-offset-4 hover:underline"
                >{{ config('about.repo_url') }}</a>
                <span class="text-ink-muted">({{ __('about.external') }})</span>
            </p>
        @endif
    </x-layout.section>

    <x-layout.section id="kredit" :heading="__('about.credits.heading')">
        <x-about.credit-list :credits="config('about.credits')" />
    </x-layout.section>

    @if (config('about.contact_email'))
        <x-layout.section id="kontak" :heading="__('about.contact.heading')" variant="alt">
            <p class="mt-4 max-w-prose text-base leading-relaxed text-ink">
                {{ __('about.contact.body') }}
            </p>
            <p class="mt-4">
                <a
                    href="mailto:{{ config('about.contact_email') }}"
                    class="font-bold text-brand underline-offset-4 hover:underline"
                >{{ config('about.contact_email') }}</a>
            </p>
        </x-layout.section>
    @endif

    @guest
        <x-layout.section id="mulai" :heading="__('about.cta.heading')" variant="brand">
            <div class="mt-6 flex flex-wrap gap-3">
                <x-ui.button :href="route('register')" size="lg" variant="accent">
                    {{ __('about.cta.primary') }}
                </x-ui.button>
                <x-ui.button :href="route('login')" size="lg" variant="secondary">
                    {{ __('about.cta.secondary') }}
                </x-ui.button>
            </div>
        </x-layout.section>
    @endguest
