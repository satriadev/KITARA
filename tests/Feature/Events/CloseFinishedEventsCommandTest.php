<?php

declare(strict_types=1);

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Support\Facades\Artisan;

it('finishes approved events that have started', function () {
    $this->freezeTime(function () {
        $expired = Event::factory()->approved()->create([
            'starts_at' => now()->subMinute(),
        ]);
        $future = Event::factory()->approved()->create([
            'starts_at' => now()->addHour(),
        ]);
        $pending = Event::factory()->create([
            'starts_at' => now()->subMinute(),
        ]);

        Artisan::call('events:close-past');

        expect($expired->fresh()->status)->toBe(EventStatus::Finished)
            ->and($future->fresh()->status)->toBe(EventStatus::Approved)
            ->and($pending->fresh()->status)->toBe(EventStatus::Pending)
            ->and(Artisan::output())->toContain('1 acara');
    });
});

it('registers the event closing command in the scheduler', function () {
    Artisan::call('schedule:list');

    expect(Artisan::output())->toContain('events:close-past');
});
