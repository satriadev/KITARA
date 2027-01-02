<x-layout.section
    id="masalah"
    :heading="__('home.problem.heading')"
    :intro="__('home.problem.lead')"
    variant="brand"
>
    <ul class="mt-12 grid gap-6 md:grid-cols-3">
        @foreach (__('home.problem.stats') as $stat)
            <li>
                <x-home.stat
                    :value="$stat['value']"
                    :description="$stat['description']"
                    :source-label="$stat['source_label']"
                    :source-url="$stat['source_url']"
                />
            </li>
        @endforeach
    </ul>
</x-layout.section>
