<?php

declare(strict_types=1);

use App\Http\Controllers\Learning\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/sign-lessons', [QuizController::class, 'index'])->name('sign-lessons.index');
Route::get('/sign-lessons/{signLesson}', [QuizController::class, 'show'])->name('sign-lessons.show');

Route::middleware(['auth', 'otp.verified', 'role:applicant,general,employer,admin'])->group(function (): void {
    Route::post('/sign-lessons/{signLesson}/quiz', [QuizController::class, 'store'])->name('sign-lessons.quiz.store');
});
