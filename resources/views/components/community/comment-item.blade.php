@props([
    'comment',
])
<li class="flex items-start gap-3 rounded-lg bg-surface-alt p-3">
    <x-community.avatar :name="$comment->user->name" size="sm" />

    <div class="min-w-0 flex-1 space-y-1.5">
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <span class="font-bold text-ink">{{ $comment->user->name }}</span>
            <x-ui.badge>{{ $comment->user->role->label() }}</x-ui.badge>
            <time datetime="{{ $comment->created_at->toIso8601String() }}" class="text-xs text-ink-muted">
                {{ $comment->created_at->translatedFormat('d M Y, H:i') }}
            </time>
        </div>

        <p class="text-sm leading-relaxed text-ink">{!! nl2br(e($comment->body)) !!}</p>

        <div class="flex flex-wrap items-center gap-2 pt-1">
            @can('delete', $comment)
                <form method="post" action="{{ route('community.comments.destroy', $comment) }}">
                    @csrf
                    @method('delete')
                    <x-ui.button
                        type="submit"
                        variant="danger"
                        size="md"
                        :aria-label="'Hapus komentar oleh '.$comment->user->name"
                    >Hapus komentar</x-ui.button>
                </form>
            @endcan

            <x-community.report-button
                :id="'comment-'.$comment->id"
                :action="route('community.comments.reports.store', $comment)"
                :trigger-label="'Laporkan komentar oleh '.$comment->user->name"
            />
        </div>
    </div>
</li>
