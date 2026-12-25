@props([
    'post',
])
<x-ui.card as="article">
    <div class="space-y-4">
        <header class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <x-community.avatar :name="$post->user->name" />
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-bold text-ink">{{ $post->user->name }}</h2>
                        <x-ui.badge variant="brand">{{ $post->user->role->label() }}</x-ui.badge>
                    </div>
                    <time datetime="{{ $post->created_at->toIso8601String() }}" class="text-xs text-ink-muted">
                        {{ $post->created_at->translatedFormat('d M Y, H:i') }}
                    </time>
                </div>
            </div>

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
        </header>

        <p class="leading-relaxed text-ink">{!! nl2br(e($post->body)) !!}</p>

        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
            <x-a11y.speak-button :text="$post->body" />

            <x-community.report-button
                :id="'post-'.$post->id"
                :action="route('community.posts.reports.store', $post)"
                :trigger-label="'Laporkan postingan oleh '.$post->user->name"
            />
        </div>

        <section aria-labelledby="comments-{{ $post->id }}" class="space-y-3">
            <h3 id="comments-{{ $post->id }}" class="flex items-center gap-2 text-sm font-bold text-ink">
                <x-heroicon-o-chat-bubble-left-ellipsis class="size-4 text-ink-muted" aria-hidden="true" />
                <span>Komentar ({{ $post->comments_count }})</span>
            </h3>

            @if ($post->comments->isNotEmpty())
                <ul class="space-y-2.5">
                    @foreach ($post->comments as $comment)
                        <x-community.comment-item :comment="$comment" />
                    @endforeach
                </ul>
            @endif

            <form method="post" action="{{ route('community.comments.store', $post) }}" class="space-y-3 pt-1">
                @csrf

                <div class="flex items-start gap-3">
                    <x-community.avatar :name="auth()->user()->name" size="sm" class="mt-7" />
                    <div class="min-w-0 flex-1">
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
                                placeholder="Tulis komentar yang membangun…"
                                required
                            />
                        </x-form.field>
                    </div>
                </div>

                <div class="flex justify-end">
                    <x-ui.button type="submit" variant="secondary">Kirim komentar</x-ui.button>
                </div>
            </form>
        </section>
    </div>
</x-ui.card>
