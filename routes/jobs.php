<?php

declare(strict_types=1);

use App\Http\Controllers\Jobs\EmployerJobController;
use Illuminate\Support\Facades\Route;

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
    });
