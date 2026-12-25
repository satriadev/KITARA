<?php

declare(strict_types=1);

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;

it('lists only approved events for logged-in users', function () {
    $approved = Event::factory()->approved()->create(['title' => 'Acara Pelatihan Tuli']);
    Event::factory()->create(['title' => 'Acara Menunggu Moderasi']);
    Event::factory()->create([
        'title' => 'Acara Ditolak Admin',
        'status' => EventStatus::Rejected,
    ]);
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->get(route('events.index'))
        ->assertOk()
        ->assertSee('Acara Pelatihan Tuli')
        ->assertSee('KITARA tidak memproses dana')
        ->assertDontSee('Acara Menunggu Moderasi')
        ->assertDontSee('Acara Ditolak Admin');

    expect($approved->title)->toBe('Acara Pelatihan Tuli');
});

it('shows approved event detail with WhatsApp button and join action', function () {
    $event = Event::factory()->approved()->create([
        'whatsapp_number' => '+62 812-3456-7890',
        'needs' => ['types' => ['volunteer', 'fund'], 'notes' => 'Dibutuhkan dua relawan.'],
        'fund_plan' => 'Dana untuk konsumsi peserta.',
    ]);
    $applicant = User::factory()->applicant()->create();

    $response = $this->actingAs($applicant)->get(route('events.show', $event));

    $response->assertOk()
        ->assertSee($event->description)
        ->assertSee('Dibutuhkan dua relawan.')
        ->assertSee('Dana untuk konsumsi peserta.')
        ->assertSee('KITARA tidak memproses dana')
        ->assertSee('Hubungi Penyelenggara')
        ->assertSee('Daftar sebagai Peserta')
        ->assertSee('wa.me/6281234567890');

    expect($response->getContent())->toContain(urlencode('Halo, saya tertarik dengan acara '.$event->title.' di KITARA.'));
});

it('hides the WhatsApp button when the organizer did not consent', function () {
    $event = Event::factory()->approved()->create([
        'contact_consent' => false,
        'whatsapp_number' => '6281234567890',
    ]);
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertDontSee('Hubungi Penyelenggara')
        ->assertDontSee('wa.me/6281234567890');
});

it('forbids applicants from viewing pending events but allows the organizer and admin', function () {
    $organizer = User::factory()->general()->create();
    $event = Event::factory()->create(['organizer_id' => $organizer->id]);
    $applicant = User::factory()->applicant()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($applicant)
        ->get(route('events.show', $event))
        ->assertForbidden();

    $this->actingAs($organizer)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Menunggu Moderasi');

    $this->actingAs($admin)
        ->get(route('events.show', $event))
        ->assertOk();
});

it('shows participant names only to the organizer', function () {
    $organizer = User::factory()->general()->create();
    $participant = User::factory()->applicant()->create(['name' => 'Peserta Rahasia']);
    $event = Event::factory()->approved()->create(['organizer_id' => $organizer->id]);
    $event->participants()->attach($participant->id);
    $other = User::factory()->applicant()->create();

    $this->actingAs($organizer)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('id="participants"', false)
        ->assertSee('Daftar Peserta')
        ->assertSee('1 peserta')
        ->assertSee('Peserta Rahasia');

    $this->actingAs($other)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('1 peserta')
        ->assertDontSee('id="participants"', false)
        ->assertDontSee('Daftar Peserta')
        ->assertDontSee('Peserta Rahasia');
});

it('links to the participant list from each organizer event card', function () {
    $organizer = User::factory()->general()->create();
    $event = Event::factory()->approved()->create(['organizer_id' => $organizer->id]);

    $this->actingAs($organizer)
        ->get(route('events.mine'))
        ->assertOk()
        ->assertSee('Lihat Pendaftar')
        ->assertSee(route('events.show', $event).'#participants', false);
});

it('shows leave action to users who already joined', function () {
    $event = Event::factory()->approved()->create();
    $applicant = User::factory()->applicant()->create();
    $event->participants()->attach($applicant->id);

    $this->actingAs($applicant)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Batalkan Pendaftaran')
        ->assertDontSee('Daftar sebagai Peserta');
});

it('shows detail link and rejection note on the organizer event list', function () {
    $organizer = User::factory()->general()->create();
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'status' => EventStatus::Rejected,
    ]);
    $event->reviews()->create([
        'admin_id' => $admin->id,
        'decision' => 'rejected',
        'note' => 'Bukti pendukung belum jelas.',
    ]);

    $this->actingAs($organizer)
        ->get(route('events.mine'))
        ->assertOk()
        ->assertSee('Bukti pendukung belum jelas.')
        ->assertSee(route('events.show', $event), false);
});

it('redirects guests away from the event listing and detail', function () {
    $event = Event::factory()->approved()->create();

    $this->get(route('events.index'))->assertRedirect(route('login'));
    $this->get(route('events.show', $event))->assertRedirect(route('login'));
});
