<?php

declare(strict_types=1);

use App\Enums\EventStatus;
use App\Enums\EvidenceType;
use App\Models\Event;
use App\Services\Events\EvidenceStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('stores identity evidence on the private verification disk', function () {
    Storage::fake('verification');
    Storage::fake('public');

    $file = UploadedFile::fake()->create('identitas.pdf', 200, 'application/pdf');

    $path = app(EvidenceStorageService::class)->store($file);

    Storage::disk('verification')->assertExists($path);
    Storage::disk('public')->assertMissing($path);
});

it('deletes evidence after an approved decision', function () {
    Storage::fake('verification');

    $path = UploadedFile::fake()
        ->create('surat.pdf', 200, 'application/pdf')
        ->store('', 'verification');

    $event = Event::factory()->create([
        'evidence_type' => EvidenceType::IntroductionLetter,
        'evidence_path' => $path,
        'status' => EventStatus::Approved,
    ]);

    app(EvidenceStorageService::class)->delete($event);

    Storage::disk('verification')->assertMissing($path);
    expect($event->refresh()->evidence_path)->toBeNull();
});

it('deletes evidence after a rejected decision', function () {
    Storage::fake('verification');

    $path = UploadedFile::fake()
        ->create('identitas.jpg', 200, 'image/jpeg')
        ->store('', 'verification');

    $event = Event::factory()->create([
        'evidence_type' => EvidenceType::IdentityCard,
        'evidence_path' => $path,
        'status' => EventStatus::Rejected,
    ]);

    app(EvidenceStorageService::class)->delete($event);

    Storage::disk('verification')->assertMissing($path);
    expect($event->refresh()->evidence_path)->toBeNull();
});

it('keeps evidence while a revision is requested', function () {
    Storage::fake('verification');

    $path = UploadedFile::fake()
        ->create('identitas.jpg', 200, 'image/jpeg')
        ->store('', 'verification');

    $event = Event::factory()->create([
        'evidence_type' => EvidenceType::IdentityCard,
        'evidence_path' => $path,
        'status' => EventStatus::RevisionRequested,
    ]);

    app(EvidenceStorageService::class)->delete($event);

    Storage::disk('verification')->assertExists($path);
    expect($event->refresh()->evidence_path)->toBe($path);
});
