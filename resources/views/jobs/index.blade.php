<x-layout.app title="Lowongan">
    <section aria-labelledby="jobs-heading" class="space-y-4">
        <h1 id="jobs-heading" class="text-2xl font-bold text-ink">Lowongan untuk Anda</h1>

        @forelse ($scoredJobs as $scoredJob)
            <article class="rounded-lg border border-line bg-surface p-4">
                <h2 class="font-bold text-ink">
                    <a href="{{ route('jobs.show', $scoredJob->job) }}" class="hover:text-brand">{{ $scoredJob->job->title }}</a>
                </h2>
                <p class="mt-1 text-sm text-ink-muted">
                    {{ $scoredJob->job->location }} &middot; Kecocokan {{ $scoredJob->match->percentage }}%
                </p>
            </article>
        @empty
            <p class="text-ink-muted">Belum ada lowongan yang cocok.</p>
        @endforelse

        {{ $scoredJobs->links() }}
    </section>
</x-layout.app>
