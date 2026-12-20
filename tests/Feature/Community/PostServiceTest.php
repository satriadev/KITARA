<?php

declare(strict_types=1);

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Services\Community\PostService;

it('creates a post with trimmed body for its author', function () {
    $user = User::factory()->create();

    $post = app(PostService::class)->createPost($user, '  Halo Komunitas KITARA  ');

    expect($post->user_id)->toBe($user->id)
        ->and($post->body)->toBe('Halo Komunitas KITARA');
});

it('rejects an empty post body', function () {
    $user = User::factory()->create();

    app(PostService::class)->createPost($user, '   ');
})->throws(InvalidArgumentException::class, 'Isi postingan tidak boleh kosong.');

it('rejects a post body longer than 1000 characters', function () {
    $user = User::factory()->create();

    app(PostService::class)->createPost($user, str_repeat('a', 1001));
})->throws(InvalidArgumentException::class, 'Isi postingan maksimal 1.000 karakter.');

it('creates a comment attached to its post and author', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $comment = app(PostService::class)->createComment($user, $post, 'Terima kasih sudah berbagi.');

    expect($comment->post_id)->toBe($post->id)
        ->and($comment->user_id)->toBe($user->id)
        ->and($comment->body)->toBe('Terima kasih sudah berbagi.');
});

it('rejects an empty comment body', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    app(PostService::class)->createComment($user, $post, '');
})->throws(InvalidArgumentException::class, 'Isi komentar tidak boleh kosong.');

it('deletes a post together with its comments', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    Comment::factory()->for($post)->for($user)->create();

    app(PostService::class)->deletePost($post);

    expect(Post::query()->count())->toBe(0)
        ->and(Comment::query()->count())->toBe(0);
});

it('deletes a single comment without removing its post', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    $comment = Comment::factory()->for($post)->for($user)->create();

    app(PostService::class)->deleteComment($comment);

    expect(Post::query()->count())->toBe(1)
        ->and(Comment::query()->count())->toBe(0);
});

it('returns the feed newest first with authors and comments loaded', function () {
    $user = User::factory()->create();
    $service = app(PostService::class);
    $older = $service->createPost($user, 'Postingan lama');
    $newer = $service->createPost($user, 'Postingan baru');
    $service->createComment($user, $newer, 'Komentar di postingan baru');

    $feed = $service->feed();

    expect($feed->total())->toBe(2)
        ->and($feed->items()[0]->id)->toBe($newer->id)
        ->and($feed->items()[1]->id)->toBe($older->id)
        ->and($feed->items()[0]->comments_count)->toBe(1)
        ->and($feed->items()[0]->relationLoaded('user'))->toBeTrue()
        ->and($feed->items()[0]->relationLoaded('comments'))->toBeTrue()
        ->and($feed->items()[0]->comments[0]->relationLoaded('user'))->toBeTrue();
});
