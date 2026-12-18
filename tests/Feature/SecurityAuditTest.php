<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('declares explicit fillable attributes on every model', function () {
    $modelFiles = glob(app_path('Models/*.php')) ?: [];

    expect($modelFiles)->not->toBeEmpty();

    foreach ($modelFiles as $modelFile) {
        $class = 'App\\Models\\'.pathinfo($modelFile, PATHINFO_FILENAME);
        $reflection = new ReflectionClass($class);
        $defaults = $reflection->getDefaultProperties();

        expect($defaults['fillable'] ?? [])->not->toBeEmpty();
    }
});

it('rate limits repeated registration attempts', function () {
    Mail::fake();

    $statuses = [];

    for ($attempt = 0; $attempt < 11; $attempt++) {
        $statuses[] = $this->post(route('register.store'), [])->getStatusCode();
    }

    expect($statuses)->toContain(429);
});

it('rate limits repeated otp resend requests', function () {
    Mail::fake();
    $user = User::factory()->unverified()->create();

    $statuses = [];

    for ($attempt = 0; $attempt < 6; $attempt++) {
        $statuses[] = $this->actingAs($user)
            ->post(route('otp.resend'))
            ->getStatusCode();
    }

    expect($statuses)->toContain(429);
});
