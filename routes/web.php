<?php

declare(strict_types=1);

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

Route::get('/', [HomeController::class, 'index'])->name('home');

require __DIR__.'/auth.php';
require __DIR__.'/profile.php';
require __DIR__.'/admin.php';
require __DIR__.'/jobs.php';
require __DIR__.'/training.php';
require __DIR__.'/learning.php';
require __DIR__.'/community.php';
require __DIR__.'/events.php';

if (app()->isLocal()) {
    Route::get('/styleguide', function () {
        $errors = new ViewErrorBag;
        $errors->put('default', new MessageBag([
            'email' => ['Email wajib diisi dengan alamat yang benar.'],
            'skills' => ['Pilih minimal satu keahlian.'],
        ]));
        session()->flash('errors', $errors);
        view()->share('errors', $errors);

        return view('styleguide');
    });
}
