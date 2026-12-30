<?php

declare(strict_types=1);

use App\Http\Controllers\Community\CommunityController;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified'])->group(function (): void {
    Route::get('/community', [CommunityController::class, 'index'])
        ->name('community.index')
        ->can('viewAny', Post::class);
    Route::post('/community/posts', [CommunityController::class, 'storePost'])
        ->name('community.posts.store')
        ->can('create', Post::class);
    Route::delete('/community/posts/{post}', [CommunityController::class, 'destroyPost'])
        ->name('community.posts.destroy')
        ->can('delete', 'post');
    Route::post('/community/posts/{post}/comments', [CommunityController::class, 'storeComment'])
        ->name('community.comments.store')
        ->can('create', Comment::class);
    Route::delete('/community/comments/{comment}', [CommunityController::class, 'destroyComment'])
        ->name('community.comments.destroy')
        ->can('delete', 'comment');
    Route::post('/community/posts/{post}/reports', [CommunityController::class, 'storePostReport'])
        ->middleware('throttle:5,1')
        ->name('community.posts.reports.store')
        ->can('create', ContentReport::class);
    Route::post('/community/comments/{comment}/reports', [CommunityController::class, 'storeCommentReport'])
        ->middleware('throttle:5,1')
        ->name('community.comments.reports.store')
        ->can('create', ContentReport::class);
});
