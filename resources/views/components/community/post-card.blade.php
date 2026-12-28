@props([
    'post',
])
<x-ui.card as="article" class="border-t-4 border-t-brand">
    <div class="space-y-4">
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-line pb-3">
            <div class="flex min-w-0 items-start gap-3">
                <x-community.avatar :name="$post->user->name" />
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="break-words font-bold text-ink">{{ $post->user->name }}</h2>
                        <x-ui.badge variant="brand">{{ $post->user->role->label() }}</x-ui.badge>
                    </div>
                    <time datetime="{{ $post->created_at->toIso8601String() }}" class="mt-0.5 flex items-center gap-1 text-xs text-ink-muted">
                        <x-heroicon-o-clock class="size-3.5 shrink-0" aria-hidden="true" />
                        {{ $post->created_at->translatedFormat('d M Y, H:i') }}
                    </time>
                </div>
            </div>

            @canany(['delete', 'report'], $post)
                <div class="flex flex-wrap items-center gap-2">
                    @can('delete', $post)
                        <form method="post" action="{{ route('community.posts.destroy', $post) }}">
                            @csrf
                            @method('delete')
                            <x-ui.button
                                type="submit"
                                variant="danger"
                                icon-only
                                :aria-label="'Hapus postingan oleh '.$post->user->name"
                            >
                                <x-heroicon-o-trash class="size-5" aria-hidden="true" />
                            </x-ui.button>
                        </form>
                    @endcan

                    @can('report', $post)
                        <x-community.report-button
                            :id="'post-'.$post->id"
                            :action="route('community.posts.reports.store', $post)"
                            :trigger-label="'Laporkan postingan oleh '.$post->user->name"
                        />
                    @endcan
                </div>
            @endcanany
        </header>

        <p class="break-words leading-relaxed text-ink">{!! nl2br(e($post->body)) !!}</p>

        <x-a11y.speak-button :text="$post->body" />

        <section aria-labelledby="comments-{{ $post->id }}" class="space-y-3 border-t border-line pt-3" x-data="postComments">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 id="comments-{{ $post->id }}" class="flex items-center gap-2 text-sm font-bold text-ink">
                    <x-heroicon-o-chat-bubble-left-ellipsis class="size-4 text-brand" aria-hidden="true" />
                    <span>Komentar ({{ $post->comments_count }})</span>
                </h3>

                <button
                    type="button"
                    x-on:click="toggle()"
                    x-bind:aria-expanded="open.toString()"
                    aria-controls="comments-panel-{{ $post->id }}"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-line-strong bg-surface px-4 font-bold text-brand hover:bg-brand-soft"
                >
                    <x-heroicon-o-chat-bubble-left-right class="size-5" aria-hidden="true" />
                    <span x-text="open ? 'Sembunyikan komentar' : 'Lihat komentar ({{ $post->comments_count }})'">Lihat komentar ({{ $post->comments_count }})</span>
                    <x-heroicon-o-chevron-down class="size-4" x-show="!open" aria-hidden="true" />
                    <x-heroicon-o-chevron-up class="size-4" x-show="open" x-cloak aria-hidden="true" />
                </button>
            </div>

            <div id="comments-panel-{{ $post->id }}" x-show="open" x-cloak class="space-y-3">
                @if ($post->comments->isNotEmpty())
                    <ul class="space-y-2.5">
                        @foreach ($post->comments as $comment)
                            <x-community.comment-item :comment="$comment" />
                        @endforeach
                    </ul>
                @else
                    <p class="rounded-lg border border-dashed border-line bg-surface-alt px-3 py-2 text-sm text-ink-muted">
                        Belum ada komentar. Mulai diskusi yang hangat dan saling mendukung.
                    </p>
                @endif

                <form method="post" action="{{ route('community.comments.store', $post) }}" class="space-y-3 rounded-lg border border-line bg-surface-alt p-3">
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
                        <x-ui.button type="submit" variant="primary">
                            <x-heroicon-o-paper-airplane class="size-5" aria-hidden="true" />
                            Kirim komentar
                        </x-ui.button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-ui.card>
