<?php

declare(strict_types=1);

namespace App\Services\Community;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class PostService
{
    public const MAX_BODY_LENGTH = 1000;

    /**
     * Newest posts first, each with its author, comments, and commenters
     * already loaded so the feed view never queries inside a loop.
     *
     * @return LengthAwarePaginator<int, Post>
     */
    public function feed(): LengthAwarePaginator
    {
        return Post::query()
            ->with(['user', 'comments.user'])
            ->withCount('comments')
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function createPost(User $user, string $body): Post
    {
        return Post::query()->create([
            'user_id' => $user->id,
            'body' => $this->cleanBody($body, 'postingan'),
        ]);
    }

    public function deletePost(Post $post): void
    {
        $post->delete();
    }

    public function createComment(User $user, Post $post, string $body): Comment
    {
        return $post->comments()->create([
            'user_id' => $user->id,
            'body' => $this->cleanBody($body, 'komentar'),
        ]);
    }

    public function deleteComment(Comment $comment): void
    {
        $comment->delete();
    }

    private function cleanBody(string $body, string $noun): string
    {
        $cleaned = trim($body);

        if ($cleaned === '') {
            throw new InvalidArgumentException("Isi {$noun} tidak boleh kosong.");
        }

        if (mb_strlen($cleaned) > self::MAX_BODY_LENGTH) {
            throw new InvalidArgumentException("Isi {$noun} maksimal 1.000 karakter.");
        }

        return $cleaned;
    }
}
