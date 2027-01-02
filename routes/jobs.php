<?php

declare(strict_types=1);

use App\Http\Controllers\Applications\ApplicationController;
use App\Http\Controllers\Applications\EmployerApplicationController;
use App\Http\Controllers\Jobs\EmployerJobController;
use App\Http\Controllers\Jobs\JobController;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified'])->group(function (): void {
    Route::get('/jobs', [JobController::class, 'index'])
        ->name('jobs.index')
        ->can('viewAny', Job::class);
    Route::get('/jobs/{job}', [JobController::class, 'show'])
        ->name('jobs.show')
        ->can('view', 'job');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('jobs.apply')
        ->can('create', [Application::class, 'job']);
    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index')
        ->can('viewAny', Application::class);
});

Route::middleware(['auth', 'otp.verified'])
    ->prefix('employer/jobs')
    ->name('employer.jobs.')
    ->group(function (): void {
        Route::get('/', [EmployerJobController::class, 'index'])
            ->name('index')
            ->can('create', Job::class);
        Route::get('/create', [EmployerJobController::class, 'create'])
            ->name('create')
            ->can('create', Job::class);
        Route::post('/', [EmployerJobController::class, 'store'])
            ->name('store')
            ->can('create', Job::class);
        Route::get('/{job}/edit', [EmployerJobController::class, 'edit'])
            ->name('edit')
            ->can('update', 'job');
        Route::put('/{job}', [EmployerJobController::class, 'update'])
            ->name('update')
            ->can('update', 'job');
        Route::post('/{job}/close', [EmployerJobController::class, 'close'])
            ->name('close')
            ->can('close', 'job');
        Route::get('/{job}/applications', [EmployerApplicationController::class, 'index'])
            ->name('applications')
            ->can('viewApplicants', 'job');
        Route::put('/applications/{application}/status', [EmployerApplicationController::class, 'update'])
            ->name('applications.status')
            ->can('updateStatus', 'application');
    });
