<?php

declare(strict_types=1);

use App\Data\Events\EventContactData;
use App\Data\Events\EventData;
use App\Data\Events\EventDetailsData;
use App\Data\Events\EventEvidenceData;
use App\Data\Events\EventNeedsData;
use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use App\Models\Event;
use App\Models\User;
use App\Services\Events\EventService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function sampleEventData(EvidenceType $evidenceType = EvidenceType::SocialLink): EventData
{
    return new EventData(
        details: new EventDetailsData(
            title: 'Pelatihan Bahasa Isyarat',
            description: 'Pelatihan dasar bahasa isyarat untuk relawan.',
            startsAt: now()->addDays(14)->format('Y-m-d H:i:s'),
            location: 'Jakarta Selatan',
            isOnline: false,
        ),
        needs: new EventNeedsData(
            types: ['volunteer'],
            notes: 'Dibutuhkan dua relawan pendamping.',
            fundPlan: null,
        ),
        contact: new EventContactData(
            organizerName: 'Komunitas Peduli Tuli',
            city: 'Jakarta',
            whatsappNumber: '6281234567890',
            contactConsent: true,
        ),
        evidence: new EventEvidenceData(
            type: $evidenceType,
            url: 'https://example.com/komunitas',
        ),
    );
}

it('creates a pending event with a social link evidence', function () {
    $organizer = User::factory()->general()->create();

    $event = app(EventService::class)->create($organizer, sampleEventData());

    expect($event->organizer_id)->toBe($organizer->id)
        ->and($event->status)->toBe(EventStatus::Pending)
        ->and($event->evidence_type)->toBe(EvidenceType::SocialLink)
        ->and($event->evidence_url)->toBe('https://example.com/komunitas')
        ->and($event->evidence_path)->toBeNull()
        ->and($event->needs)->toBe([
            'types' => ['volunteer'],
            'notes' => 'Dibutuhkan dua relawan pendamping.',
        ]);
});

it('stores uploaded evidence on the private verification disk', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();
    $file = UploadedFile::fake()->create('identitas.pdf', 200, 'application/pdf');

    $event = app(EventService::class)->create(
        $organizer,
        sampleEventData(EvidenceType::IdentityCard),
        $file,
    );

    expect($event->evidence_path)->not->toBeNull()
        ->and($event->evidence_url)->toBeNull();
    Storage::disk('verification')->assertExists($event->evidence_path);
});

it('rejects a file evidence event without an uploaded file', function () {
    $organizer = User::factory()->general()->create();

    app(EventService::class)->create($organizer, sampleEventData(EvidenceType::IntroductionLetter));
})->throws(InvalidArgumentException::class, 'Bukti pendukung wajib diunggah.');

it('registers a participant only once and can release the seat', function () {
    $service = app(EventService::class);
    $event = Event::factory()->approved()->create();
    $participant = User::factory()->applicant()->create();

    $service->join($participant, $event);
    $service->join($participant, $event);

    expect($event->participants()->count())->toBe(1);

    $service->leave($participant, $event);

    expect($event->participants()->count())->toBe(0);
});

it('resubmits a revision-requested event back to pending with new data', function () {
    $event = Event::factory()->create(['status' => EventStatus::RevisionRequested]);

    $updated = app(EventService::class)->update($event, sampleEventData());

    expect($updated->status)->toBe(EventStatus::Pending)
        ->and($updated->title)->toBe('Pelatihan Bahasa Isyarat');
});

it('keeps an approved event approved when non-critical fields change', function () {
    $startsAt = now()->addDays(14)->startOfMinute();
    $event = Event::factory()->approved()->create([
        'starts_at' => $startsAt,
        'location' => 'Jakarta Selatan',
        'whatsapp_number' => '6281234567890',
    ]);
    $data = new EventData(
        details: new EventDetailsData(
            title: 'Judul Diperbarui',
            description: 'Deskripsi diperbarui.',
            startsAt: $startsAt->format('Y-m-d H:i:s'),
            location: 'Jakarta Selatan',
            isOnline: false,
        ),
        needs: new EventNeedsData(types: ['volunteer'], notes: '', fundPlan: null),
        contact: new EventContactData(
            organizerName: 'Komunitas Peduli Tuli',
            city: 'Jakarta',
            whatsappNumber: '6281234567890',
            contactConsent: true,
        ),
        evidence: new EventEvidenceData(type: EvidenceType::SocialLink, url: 'https://example.com/komunitas'),
    );

    $updated = app(EventService::class)->update($event, $data);

    expect($updated->status)->toBe(EventStatus::Approved)
        ->and($updated->title)->toBe('Judul Diperbarui');
});

it('returns an approved event to pending when a critical field changes', function () {
    $event = Event::factory()->approved()->create([
        'starts_at' => now()->addDays(14)->startOfMinute(),
        'location' => 'Bandung',
        'whatsapp_number' => '6281234567890',
    ]);

    $updated = app(EventService::class)->update($event, sampleEventData());

    expect($updated->status)->toBe(EventStatus::Pending);
});

it('rejects updating a rejected or finished event', function (EventStatus $status) {
    $event = Event::factory()->create(['status' => $status]);

    app(EventService::class)->update($event, sampleEventData());
})->with([EventStatus::Rejected, EventStatus::Finished])
    ->throws(InvalidArgumentException::class, 'Acara berstatus ini tidak dapat diubah.');

it('replaces the evidence file and deletes the previous one on resubmit', function () {
    Storage::fake('verification');
    $oldPath = UploadedFile::fake()->create('lama.pdf', 200, 'application/pdf')->store('', 'verification');
    $event = Event::factory()->create([
        'status' => EventStatus::RevisionRequested,
        'evidence_type' => EvidenceType::IdentityCard,
        'evidence_path' => $oldPath,
        'evidence_url' => null,
    ]);
    $newFile = UploadedFile::fake()->create('baru.pdf', 200, 'application/pdf');

    $updated = app(EventService::class)->update($event, sampleEventData(EvidenceType::IdentityCard), $newFile);

    expect($updated->evidence_path)->not->toBe($oldPath);
    Storage::disk('verification')->assertMissing($oldPath);
    Storage::disk('verification')->assertExists($updated->evidence_path);
});

it('deletes the evidence file when resubmitting with a social link instead', function () {
    Storage::fake('verification');
    $oldPath = UploadedFile::fake()->create('lama.pdf', 200, 'application/pdf')->store('', 'verification');
    $event = Event::factory()->create([
        'status' => EventStatus::RevisionRequested,
        'evidence_type' => EvidenceType::IdentityCard,
        'evidence_path' => $oldPath,
        'evidence_url' => null,
    ]);

    $updated = app(EventService::class)->update($event, sampleEventData());

    expect($updated->evidence_path)->toBeNull()
        ->and($updated->evidence_url)->toBe('https://example.com/komunitas');
    Storage::disk('verification')->assertMissing($oldPath);
});

it('lists only the organizer own events', function () {
    $organizer = User::factory()->general()->create();
    Event::factory()->count(2)->create(['organizer_id' => $organizer->id]);
    Event::factory()->create();

    $events = app(EventService::class)->forOrganizer($organizer);

    expect($events->total())->toBe(2);
});
