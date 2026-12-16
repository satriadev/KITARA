<x-layout.app :title="$scoredJob->job->title">
    <article aria-labelledby="job-title" class="space-y-4">
        <h1 id="job-title" class="text-2xl font-bold text-ink">{{ $scoredJob->job->title }}</h1>
        <p class="text-ink-muted">
            {{ $scoredJob->job->employer->name }} &middot; {{ $scoredJob->job->location }}
            &middot; Kecocokan {{ $scoredJob->match->percentage }}%
        </p>
        <p class="text-ink">{{ $scoredJob->job->description }}</p>
    </article>
</x-layout.app>
