@props([
    'post',
])
<x-ui.card as="article">
    <div class="space-y-4">
        <header class="space-y-2">
            <div class="flex flex-wrap items-baseline gap-x-2 text-sm">
                <h2 class="font-bold text-ink">{{ $post->user->name }}</h2>
                <time datetime="{{ $post->created_at->toIso8601String() }}" class="text-ink-muted">
                    {{ $post->created_at->translatedFormat('d M Y, H:i') }}
                </time>
            </div>

            <p class="text-ink">{!! nl2br(e($post->body)) !!}</p>

            <div class="flex flex-wrap items-center gap-2">
                <x-a11y.speak-button :text="$post->body" />

                @can('delete', $post)
                    <form method="post" action="{{ route('community.posts.destroy', $post) }}">
                        @csrf
                        @method('delete')
                        <x-ui.button
                            type="submit"
                            variant="danger"
                            :aria-label="'Hapus postingan oleh '.$post->user->name"
                        >Hapus postingan</x-ui.button>
                    </form>
                @endcan

                <x-community.report-button
                    :id="'post-'.$post->id"
                    :action="route('community.posts.reports.store', $post)"
                    :trigger-label="'Laporkan postingan oleh '.$post->user->name"
                />
            </div>
        </header>

        <section aria-labelledby="comments-{{ $post->id }}" class="space-y-3">
            <h3 id="comments-{{ $post->id }}" class="font-bold text-ink">
                Komentar ({{ $post->comments_count }})
            </h3>

            @if ($post->comments->isNotEmpty())
                <ul class="space-y-3">
                    @foreach ($post->comments as $comment)
                        <x-community.comment-item :comment="$comment" />
                    @endforeach
                </ul>
            @endif

            <form method="post" action="{{ route('community.comments.store', $post) }}" class="space-y-3">
                @csrf

                <x-form.field
                    name="body"
                    :id="'comment-body-'.$post->id"
                    :label="'Tulis komentar untuk postingan '.$post->user->name"
                >
                    <x-ui.textarea
                        name="body"
                        :id="'comment-body-'.$post->id"
                        rows="2"
                        maxlength="1000"
                        required
                    />
                </x-form.field>

                <x-ui.button type="submit" variant="secondary">Kirim komentar</x-ui.button>
            </form>
        </section>
    </div>
</x-ui.card>
