<?php

declare(strict_types=1);

use App\Http\Controllers\Training\TrainingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified', 'role:applicant'])->group(function (): void {
    Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
    Route::get('/trainings/{training:slug}', [TrainingController::class, 'show'])->name('trainings.show');
    Route::post('/trainings/{training:slug}/steps', [TrainingController::class, 'storeStep'])->name('trainings.steps.store');
});
