<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventModerationController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\Admin\ReportModerationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/jobs/pending', [JobModerationController::class, 'queue'])->name('jobs.pending');
        Route::post('/jobs/{job}/approve', [JobModerationController::class, 'approve'])->name('jobs.approve');
        Route::post('/jobs/{job}/reject', [JobModerationController::class, 'reject'])->name('jobs.reject');
        Route::get('/events/pending', [EventModerationController::class, 'queue'])->name('events.pending');
        Route::post('/events/{event}/approve', [EventModerationController::class, 'approve'])->name('events.approve');
        Route::post('/events/{event}/revision', [EventModerationController::class, 'revision'])->name('events.revision');
        Route::post('/events/{event}/reject', [EventModerationController::class, 'reject'])->name('events.reject');
        Route::get('/events/{event}/evidence', [EventModerationController::class, 'evidence'])
            ->name('events.evidence')
            ->can('viewEvidence', 'event');
        Route::get('/reports/open', [ReportModerationController::class, 'queue'])->name('reports.open');
        Route::post('/reports/{report}/uphold', [ReportModerationController::class, 'uphold'])->name('reports.uphold');
        Route::post('/reports/{report}/dismiss', [ReportModerationController::class, 'dismiss'])->name('reports.dismiss');
    });
