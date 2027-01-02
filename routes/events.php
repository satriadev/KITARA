<?php

declare(strict_types=1);

use App\Http\Controllers\Events\EventController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'otp.verified'])
    ->prefix('events')
    ->name('events.')
    ->group(function (): void {
        Route::get('/mine', [EventController::class, 'mine'])
            ->name('mine')
            ->can('create', Event::class);
        Route::get('/create', [EventController::class, 'create'])
            ->name('create')
            ->can('create', Event::class);
        Route::post('/', [EventController::class, 'store'])
            ->name('store')
            ->can('create', Event::class);
        Route::get('/{event}/edit', [EventController::class, 'edit'])
            ->name('edit')
            ->can('update', 'event');
        Route::put('/{event}', [EventController::class, 'update'])
            ->name('update')
            ->can('update', 'event');
        Route::get('/', [EventController::class, 'index'])
            ->name('index')
            ->can('viewAny', Event::class);
        Route::get('/{event}', [EventController::class, 'show'])
            ->name('show')
            ->can('view', 'event');
        Route::post('/{event}/join', [EventController::class, 'join'])
            ->name('join')
            ->can('join', 'event');
        Route::post('/{event}/leave', [EventController::class, 'leave'])
            ->name('leave')
            ->can('leave', 'event');
    });
