<?php

declare(strict_types=1);

use App\Enums\ContentReportStatus;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Post;
use App\Models\User;

it('creates community records and resolves their relationships', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    $comment = Comment::factory()->for($post)->for($user)->create();

    $report = ContentReport::create([
        'reporter_id' => $user->id,
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
        'reason' => 'Konten tidak pantas',
        'status' => ContentReportStatus::Open,
    ]);

    expect($post->user->is($user))->toBeTrue()
        ->and($post->comments()->whereKey($comment->id)->exists())->toBeTrue()
        ->and($post->reports()->whereKey($report->id)->exists())->toBeTrue()
        ->and($report->reportable->is($post))->toBeTrue()
        ->and($report->status)->toBe(ContentReportStatus::Open);
});

it('deletes comments and reports when their parent post is deleted', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    Comment::factory()->for($post)->for($user)->create();

    ContentReport::create([
        'reporter_id' => $user->id,
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
        'reason' => 'Konten spam',
        'status' => ContentReportStatus::Open,
    ]);

    $post->delete();

    expect(Comment::count())->toBe(0)
        ->and(ContentReport::count())->toBe(0);
});
