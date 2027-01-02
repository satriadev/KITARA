<?php

declare(strict_types=1);

use App\Http\Controllers\Training\TrainingController;
use App\Models\Training;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified'])->group(function (): void {
    Route::get('/trainings', [TrainingController::class, 'index'])
        ->name('trainings.index')
        ->can('viewAny', Training::class);
    Route::get('/trainings/{training:slug}', [TrainingController::class, 'show'])
        ->name('trainings.show')
        ->can('view', 'training');
    Route::post('/trainings/{training:slug}/steps', [TrainingController::class, 'storeStep'])
        ->name('trainings.steps.store')
        ->can('saveProgress', Training::class);
});
