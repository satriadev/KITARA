<?php

declare(strict_types=1);

use App\Http\Controllers\Applications\ApplicationController;
use App\Http\Controllers\Applications\EmployerApplicationController;
use App\Http\Controllers\Jobs\EmployerJobController;
use App\Http\Controllers\Jobs\JobController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified', 'role:applicant'])->group(function (): void {
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
});

Route::middleware(['auth', 'otp.verified', 'role:employer'])
    ->prefix('employer/jobs')
    ->name('employer.jobs.')
    ->group(function (): void {
        Route::get('/', [EmployerJobController::class, 'index'])->name('index');
        Route::get('/create', [EmployerJobController::class, 'create'])->name('create');
        Route::post('/', [EmployerJobController::class, 'store'])->name('store');
        Route::get('/{job}/edit', [EmployerJobController::class, 'edit'])->name('edit');
        Route::put('/{job}', [EmployerJobController::class, 'update'])->name('update');
        Route::post('/{job}/close', [EmployerJobController::class, 'close'])->name('close');
        Route::get('/{job}/applications', [EmployerApplicationController::class, 'index'])->name('applications');
        Route::put('/applications/{application}/status', [EmployerApplicationController::class, 'update'])->name('applications.status');
    });
