<?php

declare(strict_types=1);

use App\Enums\ApplicationStatus;
use App\Enums\DisabilityType;
use App\Enums\EventStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Application;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Job;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('protects employer jobs and applicants against cross-account IDOR with not found', function () {
    $owner = User::factory()->employer()->create();
    $intruder = User::factory()->employer()->create();
    $applicant = User::factory()->applicant()->create(['name' => 'Pelamar Pribadi']);
    $job = Job::factory()->approved()->create(['employer_id' => $owner->id]);
    $application = Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $applicant->id,
    ]);

    $this->actingAs($intruder)->get(route('employer.jobs.edit', $job))->assertNotFound();
    $this->actingAs($intruder)->get(route('employer.jobs.applications', $job))
        ->assertNotFound()
        ->assertDontSee('Pelamar Pribadi');
    $this->actingAs($intruder)->put(route('employer.jobs.applications.status', $application), [
        'status' => ApplicationStatus::Reviewed->value,
    ])->assertNotFound();
    $this->actingAs($intruder)->post(route('employer.jobs.close', $job))->assertNotFound();
});

it('protects events and evidence files from unauthorized access', function () {
    Storage::fake('verification');
    $path = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')->store('', 'verification');
    $organizer = User::factory()->general()->create();
    $otherOrganizer = User::factory()->general()->create();
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'status' => EventStatus::Pending,
        'evidence_path' => $path,
    ]);

    $this->actingAs($otherOrganizer)->get(route('events.edit', $event))->assertNotFound();
    $this->actingAs($otherOrganizer)->get(route('admin.events.evidence', $event))->assertForbidden();
    $this->actingAs($organizer)->get(route('admin.events.evidence', $event))->assertForbidden();
    $this->actingAs($admin)->get(route('admin.events.evidence', $event))->assertOk();

    $eventWithoutEvidence = Event::factory()->create(['evidence_path' => null]);
    $this->actingAs($admin)->get(route('admin.events.evidence', $eventWithoutEvidence))->assertNotFound();
});

it('restricts non-approved and expired jobs and non-approved events to owners and admins', function () {
    $owner = User::factory()->employer()->create();
    $organizer = User::factory()->general()->create();
    $viewer = User::factory()->applicant()->create();
    $admin = User::factory()->admin()->create();

    $hiddenJobs = [
        Job::factory()->create(['employer_id' => $owner->id, 'status' => JobStatus::Pending, 'title' => 'Job Pending Rahasia']),
        Job::factory()->create(['employer_id' => $owner->id, 'status' => JobStatus::Rejected, 'title' => 'Job Ditolak Rahasia']),
        Job::factory()->closed()->create(['employer_id' => $owner->id, 'title' => 'Job Tutup Rahasia']),
        Job::factory()->approved()->create(['employer_id' => $owner->id, 'deadline_at' => now()->subDay(), 'title' => 'Job Kedaluwarsa Rahasia']),
    ];

    $index = $this->actingAs($viewer)->get(route('jobs.index'))->assertOk();
    foreach ($hiddenJobs as $job) {
        $index->assertDontSee($job->title);
        $this->actingAs($viewer)->get(route('jobs.show', $job))->assertNotFound();
        $this->actingAs($owner)->get(route('jobs.show', $job))->assertOk();
        $this->actingAs($admin)->get(route('jobs.show', $job))->assertOk();
    }

    $hiddenEvents = [
        Event::factory()->create(['organizer_id' => $organizer->id, 'status' => EventStatus::Pending, 'title' => 'Event Pending Rahasia']),
        Event::factory()->create(['organizer_id' => $organizer->id, 'status' => EventStatus::RevisionRequested, 'title' => 'Event Revisi Rahasia']),
        Event::factory()->create(['organizer_id' => $organizer->id, 'status' => EventStatus::Rejected, 'title' => 'Event Ditolak Rahasia']),
    ];

    $eventIndex = $this->actingAs($viewer)->get(route('events.index'))->assertOk();
    foreach ($hiddenEvents as $event) {
        $eventIndex->assertDontSee($event->title);
        $this->actingAs($viewer)->get(route('events.show', $event))->assertNotFound();
        $this->actingAs($organizer)->get(route('events.show', $event))->assertOk();
        $this->actingAs($admin)->get(route('events.show', $event))->assertOk();
    }
});

it('does not leak personal data in community, event, or employer views', function () {
    $author = User::factory()->applicant()->create([
        'name' => 'Penulis Komunitas',
        'email' => 'penulis-rahasia@contoh.id',
        'phone' => '081111222333',
        'disability_type' => DisabilityType::Deaf,
        'bio' => 'Bio rahasia penulis.',
    ]);
    $post = Post::factory()->create(['user_id' => $author->id, 'body' => 'Halo komunitas inklusif.']);
    Comment::factory()->create(['post_id' => $post->id, 'user_id' => $author->id, 'body' => 'Terima kasih sudah berbagi.']);

    $viewer = User::factory()->general()->create();
    $this->actingAs($viewer)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee('Penulis Komunitas')
        ->assertDontSee('penulis-rahasia@contoh.id')
        ->assertDontSee('081111222333')
        ->assertDontSee('deaf')
        ->assertDontSee('Bio rahasia penulis.')
        ->assertDontSee('Pelamar');

    $organizer = User::factory()->general()->create();
    $participant = User::factory()->applicant()->create([
        'name' => 'Peserta Acara',
        'email' => 'peserta-rahasia@contoh.id',
        'phone' => '082222333444',
        'disability_type' => DisabilityType::SpeechImpaired,
    ]);
    $event = Event::factory()->approved()->create(['organizer_id' => $organizer->id]);
    $event->participants()->attach($participant->id);

    $this->actingAs($organizer)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Peserta Acara')
        ->assertDontSee('peserta-rahasia@contoh.id')
        ->assertDontSee('082222333444')
        ->assertDontSee('speech_impaired');

    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    $application = Application::factory()->create([
        'job_id' => $job->id,
        'user_id' => $author->id,
        'status' => ApplicationStatus::Reviewed,
    ]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.applications', $job))
        ->assertOk()
        ->assertSee('Penulis Komunitas')
        ->assertDontSee('penulis-rahasia@contoh.id')
        ->assertDontSee('081111222333')
        ->assertDontSee('deaf')
        ->assertDontSee('Bio rahasia penulis.');

    $this->actingAs($employer)
        ->put(route('employer.jobs.applications.status', $application), [
            'status' => ApplicationStatus::Accepted->value,
        ])
        ->assertRedirect();

    $this->actingAs($employer)
        ->get(route('employer.jobs.applications', $job))
        ->assertOk()
        ->assertSee('penulis-rahasia@contoh.id')
        ->assertSee('081111222333')
        ->assertDontSee('deaf')
        ->assertDontSee('Bio rahasia penulis.');
});

it('rejects admin role on registration and prevents changing role via mass assignment or profile update', function () {
    $this->post(route('register.store'), [
        'name' => 'Penyusup',
        'email' => 'penyusup@contoh.id',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => Role::Admin->value,
    ])->assertSessionHasErrors('role');

    expect(User::query()->where('email', 'penyusup@contoh.id')->exists())->toBeFalse();

    $user = User::factory()->applicant()->create();
    expect(fn () => $user->fill(['role' => Role::Admin, 'disability_type' => null]))
        ->toThrow(MassAssignmentException::class);
    expect($user->fresh()?->role)->toBe(Role::Applicant);

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'role' => Role::Admin->value,
            'skills' => [],
        ])
        ->assertRedirect(route('profile.edit'));

    expect($user->refresh()->role)->toBe(Role::Applicant)
        ->and($user->name)->toBe('Nama Baru');
});
