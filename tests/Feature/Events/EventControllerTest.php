<?php

declare(strict_types=1);

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function eventPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Pelatihan Bahasa Isyarat',
        'description' => 'Pelatihan dasar bahasa isyarat untuk relawan.',
        'starts_at' => now()->addDays(14)->format('Y-m-d\TH:i'),
        'location' => 'Jakarta Selatan',
        'needs_types' => ['volunteer'],
        'needs_notes' => 'Dibutuhkan dua relawan pendamping.',
        'organizer_name' => 'Komunitas Peduli Tuli',
        'city' => 'Jakarta',
        'whatsapp_number' => '6281234567890',
        'contact_consent' => '1',
        'evidence_type' => 'identity_card',
        'evidence_file' => UploadedFile::fake()->create('identitas.pdf', 200, 'application/pdf'),
    ], $overrides);
}

it('renders a grouped create event form with helpful placeholders', function () {
    $organizer = User::factory()->general()->create();

    $this->actingAs($organizer)
        ->get(route('events.create'))
        ->assertOk()
        ->assertSee('Tentang acara')
        ->assertSee('Waktu dan lokasi')
        ->assertSee('Kebutuhan acara')
        ->assertSee('Kontak penyelenggara')
        ->assertSee('Bukti pendukung')
        ->assertSee('Yang perlu disiapkan')
        ->assertSee('placeholder="Contoh: Pelatihan bahasa isyarat untuk relawan"', false)
        ->assertSee('placeholder="Contoh: Aula Kelurahan Kebayoran Baru"', false)
        ->assertSee('placeholder="Contoh: 0812 3456 7890"', false)
        ->assertSee('Kirim untuk moderasi');
});

it('lets a general user create a pending event over HTTP', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();

    $this->actingAs($organizer)
        ->post(route('events.store'), eventPayload())
        ->assertRedirect(route('events.mine'))
        ->assertSessionHas('success', 'Acara berhasil dibuat dan menunggu moderasi.');

    $this->assertDatabaseHas('events', [
        'organizer_id' => $organizer->id,
        'title' => 'Pelatihan Bahasa Isyarat',
        'status' => EventStatus::Pending->value,
        'evidence_type' => 'identity_card',
    ]);
});

it('forbids applicants from creating events', function () {
    Storage::fake('verification');
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->post(route('events.store'), eventPayload())
        ->assertForbidden();

    expect(Event::query()->count())->toBe(0);
});

it('requires the contact consent to display the WhatsApp number', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();
    $payload = eventPayload();
    unset($payload['contact_consent']);

    $this->actingAs($organizer)
        ->from(route('events.create'))
        ->post(route('events.store'), $payload)
        ->assertRedirect(route('events.create'))
        ->assertSessionHasErrors('contact_consent');

    expect(Event::query()->count())->toBe(0);
});

it('requires a location for offline events but not for online ones', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();

    $this->actingAs($organizer)
        ->from(route('events.create'))
        ->post(route('events.store'), eventPayload(['location' => null]))
        ->assertSessionHasErrors('location');

    $this->actingAs($organizer)
        ->post(route('events.store'), eventPayload([
            'location' => null,
            'is_online' => '1',
            'evidence_type' => 'social_link',
            'evidence_url' => 'https://example.com/komunitas',
            'evidence_file' => null,
        ]))
        ->assertRedirect(route('events.mine'));

    $this->assertDatabaseHas('events', ['organizer_id' => $organizer->id, 'is_online' => true]);
});

it('requires a social link when the evidence type is a social link', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();

    $this->actingAs($organizer)
        ->from(route('events.create'))
        ->post(route('events.store'), eventPayload([
            'evidence_type' => 'social_link',
            'evidence_url' => null,
            'evidence_file' => null,
        ]))
        ->assertSessionHasErrors('evidence_url');
});

it('requires a fund plan when the event needs funds', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();

    $this->actingAs($organizer)
        ->from(route('events.create'))
        ->post(route('events.store'), eventPayload(['needs_types' => ['fund']]))
        ->assertSessionHasErrors('fund_plan');
});

it('rejects events that start in the past', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();

    $this->actingAs($organizer)
        ->from(route('events.create'))
        ->post(route('events.store'), eventPayload([
            'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
        ]))
        ->assertSessionHasErrors('starts_at');
});

it('lets an applicant join an approved event and leave again', function () {
    $event = Event::factory()->approved()->create();
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->from('/events')
        ->post(route('events.join', $event))
        ->assertRedirect('/events');

    expect($event->participants()->whereKey($applicant->id)->exists())->toBeTrue();

    $this->actingAs($applicant)
        ->from('/events')
        ->post(route('events.leave', $event))
        ->assertRedirect('/events');

    expect($event->participants()->whereKey($applicant->id)->exists())->toBeFalse();
});

it('forbids joining a pending event or ones own event', function () {
    $pending = Event::factory()->create();
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->post(route('events.join', $pending))
        ->assertForbidden();

    $organizer = User::factory()->general()->create();
    $own = Event::factory()->approved()->create(['organizer_id' => $organizer->id]);

    $this->actingAs($organizer)
        ->post(route('events.join', $own))
        ->assertForbidden();
});

it('shows the admin note and lets the organizer resubmit a revised event', function () {
    Storage::fake('verification');
    $admin = User::factory()->admin()->create();
    $organizer = User::factory()->general()->create();
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'status' => EventStatus::RevisionRequested,
        'evidence_type' => 'social_link',
    ]);
    $event->reviews()->create([
        'admin_id' => $admin->id,
        'decision' => 'revision_requested',
        'note' => 'Perbaiki deskripsi dan jam mulai.',
    ]);

    $this->actingAs($organizer)
        ->get(route('events.mine'))
        ->assertOk()
        ->assertSee('Perbaiki deskripsi dan jam mulai.');

    $this->actingAs($organizer)
        ->get(route('events.edit', $event))
        ->assertOk()
        ->assertSee('Perbaiki deskripsi dan jam mulai.');

    $this->actingAs($organizer)
        ->put(route('events.update', $event), eventPayload([
            'title' => 'Pelatihan Bahasa Isyarat Dasar',
            'evidence_type' => 'social_link',
            'evidence_url' => 'https://example.com/komunitas',
            'evidence_file' => null,
        ]))
        ->assertRedirect(route('events.mine'))
        ->assertSessionHas('success', 'Perubahan acara berhasil dikirim ulang dan menunggu moderasi.');

    expect($event->refresh()->status)->toBe(EventStatus::Pending)
        ->and($event->title)->toBe('Pelatihan Bahasa Isyarat Dasar');
});

it('forbids editing rejected events or viewing another organizers event edit page', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();
    $rejected = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'status' => EventStatus::Rejected,
    ]);

    $this->actingAs($organizer)
        ->get(route('events.edit', $rejected))
        ->assertForbidden();

    $this->actingAs($organizer)
        ->put(route('events.update', $rejected), eventPayload())
        ->assertForbidden();

    $other = User::factory()->general()->create();
    $revision = Event::factory()->create([
        'organizer_id' => $other->id,
        'status' => EventStatus::RevisionRequested,
    ]);

    $this->actingAs($organizer)
        ->get(route('events.edit', $revision))
        ->assertNotFound();
});

it('requires evidence when a resubmitted event never had a file', function () {
    Storage::fake('verification');
    $organizer = User::factory()->general()->create();
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'status' => EventStatus::RevisionRequested,
        'evidence_path' => null,
    ]);

    $this->actingAs($organizer)
        ->from(route('events.edit', $event))
        ->put(route('events.update', $event), eventPayload([
            'evidence_type' => 'identity_card',
            'evidence_file' => null,
        ]))
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHasErrors('evidence_file');
});

it('redirects guests away from creating events', function () {
    $this->post(route('events.store'), eventPayload())
        ->assertRedirect(route('login'));
});
