@props([
    'comment',
])
<li class="space-y-2 border-t border-line pt-3">
    <div class="flex flex-wrap items-baseline gap-x-2 text-sm">
        <span class="font-bold text-ink">{{ $comment->user->name }}</span>
        <time datetime="{{ $comment->created_at->toIso8601String() }}" class="text-ink-muted">
            {{ $comment->created_at->translatedFormat('d M Y, H:i') }}
        </time>
    </div>

    <p class="text-ink">{!! nl2br(e($comment->body)) !!}</p>

    <div class="flex flex-wrap items-center gap-2">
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
</li>
