<?php

declare(strict_types=1);

use App\Http\Controllers\Learning\QuizController;
use App\Models\SignLesson;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified'])->group(function (): void {
    Route::get('/sign-lessons', [QuizController::class, 'index'])
        ->name('sign-lessons.index')
        ->can('viewAny', SignLesson::class);
    Route::get('/sign-lessons/{signLesson}', [QuizController::class, 'show'])
        ->name('sign-lessons.show')
        ->can('view', 'signLesson');
    Route::post('/sign-lessons/{signLesson}/quiz', [QuizController::class, 'store'])
        ->name('sign-lessons.quiz.store')
        ->can('submit', 'signLesson');
});
