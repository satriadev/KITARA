<?php

declare(strict_types=1);

use App\Enums\ContentReportStatus;
use App\Enums\EventDecision;
use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\EventReview;
use App\Models\User;
use Illuminate\Database\QueryException;

it('links events to organizer, participants, reviews, and reports', function () {
    $organizer = User::factory()->general()->create();
    $participant = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->for($organizer, 'organizer')->approved()->create([
        'is_online' => true,
        'location' => null,
        'needs' => ['types' => ['volunteer', 'goods'], 'notes' => 'Dibutuhkan 2 relawan.'],
        'evidence_type' => EvidenceType::SocialLink,
        'evidence_url' => 'https://example.org/komunitas',
    ]);
    EventParticipant::factory()->create([
        'event_id' => $event->id,
        'user_id' => $participant->id,
    ]);
    $review = EventReview::factory()->create([
        'event_id' => $event->id,
        'admin_id' => $admin->id,
        'decision' => EventDecision::Approved,
    ]);
    $report = ContentReport::factory()->create([
        'reporter_id' => $participant->id,
        'reportable_type' => $event->getMorphClass(),
        'reportable_id' => $event->id,
        'status' => ContentReportStatus::Open,
    ]);

    $event->load('organizer', 'participants', 'reviews', 'reports');
    $review->load('event', 'admin');
    $organizer->load('organizedEvents');

    expect($event->status)->toBe(EventStatus::Approved)
        ->and($event->evidence_type)->toBe(EvidenceType::SocialLink)
        ->and($event->is_online)->toBeTrue()
        ->and($event->location)->toBeNull()
        ->and($event->needs)->toBe(['types' => ['volunteer', 'goods'], 'notes' => 'Dibutuhkan 2 relawan.'])
        ->and($event->organizer->is($organizer))->toBeTrue()
        ->and($event->participants->first()?->is($participant))->toBeTrue()
        ->and($event->reviews->first()?->is($review))->toBeTrue()
        ->and($event->reports->first()?->is($report))->toBeTrue()
        ->and($review->decision)->toBe(EventDecision::Approved)
        ->and($review->event->is($event))->toBeTrue()
        ->and($review->admin->is($admin))->toBeTrue()
        ->and($organizer->organizedEvents->first()?->is($event))->toBeTrue();
});

it('prevents the same user from joining the same event twice', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();

    $event->participants()->attach($user->id, ['created_at' => now()]);

    expect($event->participants()->whereKey($user->id)->exists())->toBeTrue()
        ->and(fn () => $event->participants()->attach($user->id, ['created_at' => now()]))
        ->toThrow(QueryException::class);
});

it('deletes participants, reviews, and reports when their event is deleted', function () {
    $event = Event::factory()->create();
    EventParticipant::factory()->create(['event_id' => $event->id]);
    EventReview::factory()->create(['event_id' => $event->id]);
    ContentReport::factory()->create([
        'reportable_type' => $event->getMorphClass(),
        'reportable_id' => $event->id,
    ]);

    $event->delete();

    expect(EventParticipant::query()->count())->toBe(0)
        ->and(EventReview::query()->count())->toBe(0)
        ->and(ContentReport::query()->count())->toBe(0);
});

it('removes participations when a user is deleted and keeps reviews as audit history', function () {
    $participant = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create();
    EventParticipant::factory()->create([
        'event_id' => $event->id,
        'user_id' => $participant->id,
    ]);
    $review = EventReview::factory()->create([
        'event_id' => $event->id,
        'admin_id' => $admin->id,
    ]);

    $participant->delete();
    $admin->delete();
    $review->refresh();

    expect(EventParticipant::query()->count())->toBe(0)
        ->and(EventReview::query()->count())->toBe(1)
        ->and($review->admin_id)->toBeNull();
});
