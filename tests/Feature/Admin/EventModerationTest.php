<?php

declare(strict_types=1);

use App\Enums\EventDecision;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use App\Services\Events\EventModerationService;
use Illuminate\Support\Facades\Storage;

function pendingEvent(array $attributes = []): Event
{
    return Event::factory()->create(array_merge([
        'status' => EventStatus::Pending,
    ], $attributes));
}

it('approves a pending event and records the review', function () {
    Storage::fake('verification');
    $admin = User::factory()->admin()->create();
    $event = pendingEvent(['evidence_path' => 'support.jpg']);
    Storage::disk('verification')->put('support.jpg', 'private evidence');

    app(EventModerationService::class)->approve($event, $admin, '  Bukti lengkap.  ');

    expect($event->refresh()->status)->toBe(EventStatus::Approved)
        ->and($event->evidence_path)->toBeNull()
        ->and($event->reviews()->first()?->decision)->toBe(EventDecision::Approved)
        ->and($event->reviews()->first()?->note)->toBe('Bukti lengkap.')
        ->and(Storage::disk('verification')->exists('support.jpg'))->toBeFalse();
});

it('requests revision and rejection with required notes', function () {
    $admin = User::factory()->admin()->create();
    $event = pendingEvent();

    app(EventModerationService::class)->requestRevision($event, $admin, 'Tambahkan surat pengantar.');

    expect($event->refresh()->status)->toBe(EventStatus::RevisionRequested)
        ->and($event->reviews()->first()?->decision)->toBe(EventDecision::RevisionRequested);

    $event = pendingEvent();
    app(EventModerationService::class)->reject($event, $admin, 'Bukti tidak sesuai.');

    expect($event->refresh()->status)->toBe(EventStatus::Rejected)
        ->and($event->reviews()->first()?->decision)->toBe(EventDecision::Rejected);
});

it('refuses to moderate an event that is no longer pending', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->approved()->create();

    app(EventModerationService::class)->approve($event, $admin, null);
})->throws(InvalidArgumentException::class);

it('lists only pending events in the queue, oldest first and searchable', function () {
    $oldest = pendingEvent(['title' => 'Bazar Ramah Disabilitas']);
    $newest = pendingEvent(['title' => 'Pelatihan Komunitas']);
    Event::factory()->approved()->create(['title' => 'Acara Disetujui']);

    $service = app(EventModerationService::class);

    expect(array_column($service->pending()->items(), 'id'))->toBe([$oldest->id, $newest->id])
        ->and(array_column($service->pending('pelatihan')->items(), 'id'))->toBe([$newest->id])
        ->and($service->pending('disetujui')->total())->toBe(0);
});

it('moderates events through the admin queue over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $event = pendingEvent(['title' => 'Acara Menunggu']);

    $this->actingAs($admin)
        ->get(route('admin.events.pending'))
        ->assertOk()
        ->assertSee('Acara Menunggu');

    $this->actingAs($admin)
        ->post(route('admin.events.revision', $event), ['note' => 'Lengkapi surat pengantar'])
        ->assertRedirect(route('admin.events.pending'))
        ->assertSessionHasNoErrors();

    expect($event->refresh()->status)->toBe(EventStatus::RevisionRequested);
});

it('requires notes for revision and rejection over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $event = pendingEvent();

    $this->actingAs($admin)
        ->post(route('admin.events.revision', $event), ['note' => ''])
        ->assertSessionHasErrors('note');

    expect($event->refresh()->status)->toBe(EventStatus::Pending);
});

it('forbids non-admins from moderating events', function () {
    $general = User::factory()->general()->create();
    $event = pendingEvent();

    $this->actingAs($general)
        ->get(route('admin.events.pending'))
        ->assertForbidden();

    $this->actingAs($general)
        ->post(route('admin.events.approve', $event), [])
        ->assertForbidden();
});

it('serves private evidence only to admins', function () {
    Storage::fake('verification');
    Storage::disk('verification')->put('support.jpg', 'private evidence');

    $admin = User::factory()->admin()->create();
    $event = pendingEvent(['evidence_path' => 'support.jpg']);

    $this->actingAs($admin)
        ->get(route('admin.events.evidence', $event))
        ->assertOk()
        ->assertDownload('support.jpg');

    $general = User::factory()->general()->create();
    $this->actingAs($general)
        ->get(route('admin.events.evidence', $event))
        ->assertForbidden();
});
