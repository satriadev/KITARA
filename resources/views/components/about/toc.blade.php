<nav
    aria-label="{{ __('about.toc.label') }}"
    {{ $attributes->merge(['class' => 'rounded-lg border border-line bg-surface-alt p-4']) }}
>
    <p class="font-bold text-ink">{{ __('about.toc.heading') }}</p>
    <ul class="mt-2 grid gap-x-6 gap-y-1 sm:grid-cols-2">
        @foreach (__('about.sections') as $id => $label)
            @continue($id === 'kontak' && ! config('about.contact_email'))
            <li>
                <a href="#{{ $id }}" class="inline-flex min-h-11 items-center text-brand underline-offset-4 hover:underline">
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
