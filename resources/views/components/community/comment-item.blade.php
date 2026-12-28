@props([
    'comment',
])
<li class="flex items-start gap-3 rounded-lg border border-line bg-surface-alt p-3">
    <x-community.avatar :name="$comment->user->name" size="sm" />

    <div class="min-w-0 flex-1 space-y-1.5">
        <div class="flex flex-wrap items-start justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
                <span class="break-words font-bold text-ink">{{ $comment->user->name }}</span>
                <x-ui.badge variant="brand">{{ $comment->user->role->label() }}</x-ui.badge>
                <time datetime="{{ $comment->created_at->toIso8601String() }}" class="flex items-center gap-1 text-xs text-ink-muted">
                    <x-heroicon-o-clock class="size-3.5 shrink-0" aria-hidden="true" />
                    {{ $comment->created_at->translatedFormat('d M Y, H:i') }}
                </time>
            </div>

            @canany(['delete', 'report'], $comment)
                <div class="flex flex-wrap items-center gap-2">
                    @can('delete', $comment)
                        <form method="post" action="{{ route('community.comments.destroy', $comment) }}">
                            @csrf
                            @method('delete')
                            <x-ui.button
                                type="submit"
                                variant="danger"
                                icon-only
                                :aria-label="'Hapus komentar oleh '.$comment->user->name"
                            >
                                <x-heroicon-o-trash class="size-5" aria-hidden="true" />
                            </x-ui.button>
                        </form>
                    @endcan

                    @can('report', $comment)
                        <x-community.report-button
                            :id="'comment-'.$comment->id"
                            :action="route('community.comments.reports.store', $comment)"
                            :trigger-label="'Laporkan komentar oleh '.$comment->user->name"
                            icon-only
                        />
                    @endcan
                </div>
            @endcanany
        </div>

        <p class="break-words text-sm leading-relaxed text-ink">{!! nl2br(e($comment->body)) !!}</p>
    </div>
</li>
