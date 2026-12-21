<?php

declare(strict_types=1);

use App\Http\Controllers\Events\EventController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified', 'role:general'])
    ->prefix('events')
    ->name('events.')
    ->group(function (): void {
        Route::get('/mine', [EventController::class, 'mine'])->name('mine');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
        Route::put('/{event}', [EventController::class, 'update'])->name('update');
    });

Route::middleware(['auth', 'otp.verified', 'role:applicant,general,employer,admin'])
    ->prefix('events')
    ->name('events.')
    ->group(function (): void {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/{event}', [EventController::class, 'show'])->name('show');
        Route::post('/{event}/join', [EventController::class, 'join'])->name('join');
        Route::post('/{event}/leave', [EventController::class, 'leave'])->name('leave');
    });
