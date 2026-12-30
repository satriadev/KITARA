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

it('searches approved events by title and location', function () {
    $titleMatch = Event::factory()->approved()->create([
        'title' => 'Festival Inklusif Bandung',
        'category' => 'Karier',
        'description' => 'Festival pencarian kerja.',
        'location' => 'Gedung Merdeka',
        'city' => 'Surabaya',
        'organizer_name' => 'Forum Kerja',
    ]);
    $locationMatch = Event::factory()->approved()->create([
        'title' => 'Lokakarya Aksesibilitas',
        'category' => 'Teknologi',
        'description' => 'Lokakarya pembaca layar.',
        'location' => 'Gedung Bandung Kreatif',
        'city' => 'Surabaya',
        'organizer_name' => 'Komunitas Digital',
    ]);
    $pendingMatch = Event::factory()->create([
        'title' => 'Acara Bandung Menunggu',
        'category' => 'Karier',
        'description' => 'Acara yang belum disetujui.',
        'location' => 'Gedung Merdeka',
        'city' => 'Surabaya',
        'organizer_name' => 'Forum Kerja',
    ]);
    $unmatched = Event::factory()->approved()->create([
        'title' => 'Pameran Seni Surabaya',
        'category' => 'Seni',
        'description' => 'Pameran seni rupa.',
        'location' => 'Galeri Surabaya',
        'city' => 'Surabaya',
        'organizer_name' => 'Sanggar Seni',
    ]);
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->get(route('events.index', ['search' => 'Bandung']))
        ->assertOk()
        ->assertSee($titleMatch->title)
        ->assertSee($locationMatch->title)
        ->assertSee('name="search"', false)
        ->assertSee('value="Bandung"', false)
        ->assertSee('Hapus pencarian')
        ->assertDontSee($pendingMatch->title)
        ->assertDontSee($unmatched->title);
});

it('shows an empty state when no event matches the search', function () {
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->get(route('events.index', ['search' => 'Tidak ada']))
        ->assertOk()
        ->assertSee('Tidak ada acara yang cocok')
        ->assertSee('Coba kata kunci lain atau hapus pencarian.')
        ->assertSee('value="Tidak ada"', false);
});

it('keeps the event search when moving to another results page', function () {
    Event::factory()->approved()->count(13)->create([
        'title' => 'Kegiatan Bandung',
        'category' => 'Komunitas',
        'description' => 'Kegiatan komunitas inklusif.',
        'location' => 'Gedung Merdeka',
        'city' => 'Surabaya',
        'organizer_name' => 'Forum Kerja',
    ]);
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->get(route('events.index', ['search' => 'Bandung']))
        ->assertOk()
        ->assertSee('search=Bandung', false)
        ->assertSee('page=2', false);
});

it('rejects an event search longer than 255 characters', function () {
    $applicant = User::factory()->applicant()->create();

    $this->from(route('events.index'))
        ->actingAs($applicant)
        ->get(route('events.index', ['search' => str_repeat('x', 256)]))
        ->assertSessionHasErrors(['search' => 'Kata kunci pencarian maksimal 255 karakter.']);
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

it('hides pending events from non-organizers with not found but allows organizer and admin', function () {
    $organizer = User::factory()->general()->create();
    $event = Event::factory()->create(['organizer_id' => $organizer->id]);
    $applicant = User::factory()->applicant()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($applicant)
        ->get(route('events.show', $event))
        ->assertNotFound();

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

it('renders interactive map container, category badge, and coordinates for offline events', function () {
    $event = Event::factory()->approved()->create([
        'title' => 'Pameran Seni Difabel Inklusif',
        'category' => 'Seni & Budaya',
        'location' => 'Galeri Balai Pemuda, Jl. Gubernur Suryo No. 15',
        'city' => 'Surabaya',
        'latitude' => -7.262842,
        'longitude' => 112.744158,
        'is_online' => false,
    ]);
    $applicant = User::factory()->applicant()->create();

    $response = $this->actingAs($applicant)->get(route('events.show', $event));

    $response->assertOk()
        ->assertSee('id="event-map"', false)
        ->assertSee('Pameran Seni Difabel Inklusif')
        ->assertSee('Seni & Budaya')
        ->assertSee('Tatap Muka di Lokasi')
        ->assertSee('Galeri Balai Pemuda')
        ->assertSee('Surabaya')
        ->assertSee('leaflet')
        ->assertSee('-7.262842')
        ->assertSee('112.744158');

    expect($event->coordinates())->toBe([
        'lat' => -7.262842,
        'lng' => 112.744158,
    ]);
});

it('renders online banner without map container for virtual events', function () {
    $event = Event::factory()->approved()->online()->create([
        'title' => 'Webinar Aksesibilitas Nasional',
        'category' => 'Teknologi & Desain',
    ]);
    $applicant = User::factory()->applicant()->create();

    $response = $this->actingAs($applicant)->get(route('events.show', $event));

    $response->assertOk()
        ->assertSee('Acara Daring (Online)')
        ->assertSee('Webinar Aksesibilitas Nasional')
        ->assertSee('Teknologi & Desain')
        ->assertSee('Diselenggarakan Secara Daring')
        ->assertDontSee('id="event-map"', false);

    expect($event->coordinates())->toBeNull();
});
