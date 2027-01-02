<?php

declare(strict_types=1);

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

require __DIR__.'/auth.php';
require __DIR__.'/profile.php';
require __DIR__.'/admin.php';
require __DIR__.'/jobs.php';
require __DIR__.'/training.php';
require __DIR__.'/learning.php';
require __DIR__.'/community.php';
require __DIR__.'/events.php';
