<?php

declare(strict_types=1);

use App\Enums\ApplicationStatus;
use App\Enums\DisabilityType;
use App\Enums\Role;
use App\Enums\SkillType;
use App\Mail\OtpMail;
use App\Models\Application;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('completes the main flow from registration to application', function () {
    Mail::fake();

    $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'title' => 'Staf Administrasi',
        'deadline_at' => now()->addDays(7),
    ]);
    $job->skills()->attach($excel, ['type' => SkillType::Required->value]);

    $this->post(route('register.store'), [
        'name' => 'Pelamar Baru',
        'email' => 'pelamar-baru@kitara.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => Role::Applicant->value,
        'disability_type' => DisabilityType::Deaf->value,
        'accepted' => 1,
    ])
        ->assertRedirect(route('otp.notice'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    $applicant = User::query()->where('email', 'pelamar-baru@kitara.test')->firstOrFail();

    expect($applicant->role)->toBe(Role::Applicant)
        ->and($applicant->disability_type)->toBe(DisabilityType::Deaf)
        ->and($applicant->email_verified_at)->toBeNull();

    $issuedCode = '';
    Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$issuedCode): bool {
        $issuedCode = $mail->code;

        return true;
    });

    $this->from(route('otp.notice'))
        ->post(route('otp.verify'), ['code' => '000000'])
        ->assertRedirect(route('otp.notice'))
        ->assertSessionHasErrors('code');

    $this->post(route('otp.verify'), ['code' => $issuedCode])
        ->assertRedirect('/')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    expect($applicant->fresh()?->email_verified_at)->not->toBeNull();

    $this->put(route('profile.update'), [
        'name' => 'Pelamar Baru',
        'phone' => '081234567890',
        'bio' => 'Saya berpengalaman administrasi.',
        'skills' => [$excel->id],
    ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHasNoErrors();

    expect($applicant->skills()->pluck('skills.id')->all())->toBe([$excel->id]);

    $this->get(route('jobs.index'))
        ->assertOk()
        ->assertSee('Staf Administrasi');

    $this->post(route('jobs.apply', $job), ['message' => 'Saya siap bergabung.'])
        ->assertRedirect(route('applications.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    $application = Application::query()->first();

    expect($application?->user_id)->toBe($applicant->id)
        ->and($application?->job_id)->toBe($job->id)
        ->and($application?->status)->toBe(ApplicationStatus::Submitted);

    $this->get(route('applications.index'))
        ->assertOk()
        ->assertSee('Staf Administrasi');
});
