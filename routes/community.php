<?php

declare(strict_types=1);

use App\Http\Controllers\Community\CommunityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified'])->group(function (): void {
    Route::get('/community', [CommunityController::class, 'index'])
        ->name('community.index');
    Route::post('/community/posts', [CommunityController::class, 'storePost'])
        ->name('community.posts.store');
    Route::delete('/community/posts/{post}', [CommunityController::class, 'destroyPost'])
        ->name('community.posts.destroy');
    Route::post('/community/posts/{post}/comments', [CommunityController::class, 'storeComment'])
        ->name('community.comments.store');
    Route::delete('/community/comments/{comment}', [CommunityController::class, 'destroyComment'])
        ->name('community.comments.destroy');
    Route::post('/community/posts/{post}/reports', [CommunityController::class, 'storePostReport'])
        ->middleware('throttle:5,1')
        ->name('community.posts.reports.store');
    Route::post('/community/comments/{comment}/reports', [CommunityController::class, 'storeCommentReport'])
        ->middleware('throttle:5,1')
        ->name('community.comments.reports.store');
});
