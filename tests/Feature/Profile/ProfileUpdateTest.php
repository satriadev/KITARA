<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\Event;
use App\Models\Skill;
use App\Models\User;
use App\Services\Profile\SkillChecklistService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

function profilePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Rina Kartika',
        'phone' => '081234567890',
        'bio' => 'Penyandang tunarungu, terbiasa administrasi data.',
    ], $overrides);
}

it('updates an applicant profile and replaces the skill checklist', function () {
    $applicant = User::factory()->applicant()->create(['name' => 'Nama Lama']);
    $first = Skill::factory()->create(['name' => 'Mengetik Cepat', 'category' => 'office']);
    $second = Skill::factory()->create(['name' => 'Desain Grafis', 'category' => 'design']);
    $third = Skill::factory()->create(['name' => 'Bahasa Isyarat', 'category' => 'communication']);
    $applicant->skills()->attach($first);

    $this->actingAs($applicant)
        ->put(route('profile.update'), profilePayload([
            'skills' => [$second->id, $third->id],
        ]))
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Profil berhasil diperbarui.');

    $applicant->refresh();

    expect($applicant->name)->toBe('Rina Kartika')
        ->and($applicant->phone)->toBe('081234567890')
        ->and($applicant->bio)->toBe('Penyandang tunarungu, terbiasa administrasi data.')
        ->and($applicant->skills()->pluck('skills.id')->all())
        ->toBe([$second->id, $third->id]);
});

it('clears the checklist when no skill is submitted for an applicant', function () {
    $applicant = User::factory()->applicant()->create();
    $skill = Skill::factory()->create();
    $applicant->skills()->attach($skill);

    $payload = profilePayload();
    unset($payload['skills']);

    $this->actingAs($applicant)
        ->put(route('profile.update'), $payload)
        ->assertSessionHasNoErrors();

    expect($applicant->skills()->count())->toBe(0);
});

it('rejects an unknown skill id without changing the profile', function () {
    $applicant = User::factory()->applicant()->create(['name' => 'Nama Lama']);

    $this->actingAs($applicant)
        ->put(route('profile.update'), profilePayload(['skills' => [999999]]))
        ->assertSessionHasErrors('skills.0');

    expect($applicant->refresh()->name)->toBe('Nama Lama')
        ->and($applicant->skills()->count())->toBe(0);
});

it('rejects a submitted checklist for non-applicant roles', function () {
    $employer = User::factory()->employer()->create(['name' => 'Nama Lama']);
    $skill = Skill::factory()->create();

    $this->actingAs($employer)
        ->put(route('profile.update'), profilePayload(['skills' => [$skill->id]]))
        ->assertSessionHasErrors('skills');

    expect($employer->refresh()->name)->toBe('Nama Lama')
        ->and($employer->skills()->count())->toBe(0);
});

it('lets a general user update the profile without a checklist section', function () {
    $general = User::factory()->general()->create();

    $this->actingAs($general)
        ->put(route('profile.update'), profilePayload())
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHasNoErrors();

    expect($general->refresh()->name)->toBe('Rina Kartika')
        ->and($general->role)->toBe(Role::General);
});

it('shows grouped skills with the current selection checked on the edit page', function () {
    $applicant = User::factory()->applicant()->create();
    $checked = Skill::factory()->create(['name' => 'Mengetik Cepat', 'category' => 'office']);
    Skill::factory()->create(['name' => 'Desain Grafis', 'category' => 'design']);
    $applicant->skills()->attach($checked);

    $this->actingAs($applicant)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('office')
        ->assertSee('Mengetik Cepat')
        ->assertSee('Desain Grafis')
        ->assertViewHas('selectedSkillIds', [$checked->id])
        ->assertSee('value="'.$checked->id.'"', false)
        ->assertSee('checked', false);
});

it('lays out the applicant profile in two columns with identity on the left and skills on the right', function () {
    $applicant = User::factory()->applicant()->create();
    Skill::factory()->create(['name' => 'Mengetik Cepat']);

    $this->actingAs($applicant)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertViewHas('isApplicant', true)
        ->assertSee('Identitas dan Kontak')
        ->assertSee('Checklist keahlian')
        ->assertSee('lg:grid-cols-2', false)
        ->assertSee('lg:border-l', false)
        ->assertSee('max-w-5xl', false)
        ->assertSee('<div class="bg-surface py-8">', false)
        ->assertSee('max-h-[24rem]', false)
        ->assertSee('overflow-y-auto', false)
        ->assertSee('sm:grid-cols-2', false)
        ->assertSee('<details', false);
});

it('keeps the profile as a single column for non-applicants without a checklist', function () {
    $general = User::factory()->general()->create();

    $this->actingAs($general)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertViewHas('isApplicant', false)
        ->assertSee('Identitas dan Kontak')
        ->assertDontSee('Checklist keahlian')
        ->assertDontSee('lg:grid-cols-2', false)
        ->assertDontSee('max-w-5xl', false);
});

it('prefills name, phone, and bio from the current user on the edit page', function () {
    $applicant = User::factory()->applicant()->create([
        'name' => 'Rina Kartika',
        'phone' => '081234567890',
        'bio' => 'Penyandang tunarungu, terbiasa administrasi data.',
    ]);

    $this->actingAs($applicant)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('value="Rina Kartika"', false)
        ->assertSee('value="081234567890"', false)
        ->assertSee('Penyandang tunarungu, terbiasa administrasi data.')
        ->assertSee('placeholder="Nama lengkap"', false)
        ->assertSee('placeholder="Contoh: 0812 3456 7890"', false)
        ->assertSee('placeholder="Ceritakan singkat pengalaman dan minat kerja Anda"', false)
        ->assertSee('placeholder="Masukkan kata sandi saat ini"', false);
});

it('shows an empty state when no skills are available yet', function () {
    $applicant = User::factory()->applicant()->create();

    $this->actingAs($applicant)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Belum ada keahlian tersedia');
});

it('requires a correct password and confirmation to delete an account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'kata-sandi-salah',
            'confirmation' => '1',
        ])
        ->assertSessionHasErrors('password');

    expect(User::query()->whereKey($user->id)->exists())->toBeTrue();

    $this->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ])
        ->assertSessionHasErrors('confirmation');

    expect(User::query()->whereKey($user->id)->exists())->toBeTrue();
});

it('deletes the account and its private event evidence', function () {
    Storage::fake('verification');
    Storage::disk('verification')->put('bukti-privat.pdf', 'konten');

    $organizer = User::factory()->general()->create();
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'evidence_type' => 'identity_card',
        'evidence_path' => 'bukti-privat.pdf',
    ]);

    $this->actingAs($organizer)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
            'confirmation' => '1',
        ])
        ->assertRedirect('/')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Akun Anda berhasil dihapus.');

    $this->assertGuest();
    expect(User::query()->whereKey($organizer->id)->exists())->toBeFalse()
        ->and(Event::query()->whereKey($event->id)->exists())->toBeFalse();
    Storage::disk('verification')->assertMissing('bukti-privat.pdf');
});

it('redirects guests to the login page', function () {
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->put(route('profile.update'), profilePayload())->assertRedirect(route('login'));
});

it('redirects unverified users to the OTP page', function () {
    $applicant = User::factory()->applicant()->unverified()->create();

    $this->actingAs($applicant)
        ->get(route('profile.edit'))
        ->assertRedirect(route('otp.notice'));
});

it('checklist service refuses to sync skills for non-applicants', function () {
    $employer = User::factory()->employer()->create();

    app(SkillChecklistService::class)->sync($employer, [1]);
})->throws(InvalidArgumentException::class);

it('checklist service deduplicates submitted skill ids', function () {
    $applicant = User::factory()->applicant()->create();
    $skill = Skill::factory()->create();

    app(SkillChecklistService::class)->sync($applicant, [$skill->id, $skill->id]);

    expect($applicant->skills()->count())->toBe(1);
});

it('checklist service builds grouped options keyed by skill id', function () {
    $typing = Skill::factory()->create(['name' => 'Mengetik Cepat', 'category' => 'office']);
    $design = Skill::factory()->create(['name' => 'Desain Grafis', 'category' => 'design']);

    $options = app(SkillChecklistService::class)->groupedOptions();

    expect($options)->toBe([
        'design' => [$design->id => 'Desain Grafis'],
        'office' => [$typing->id => 'Mengetik Cepat'],
    ]);
});

it('checklist service groups every skill by category', function () {
    Skill::factory()->create(['category' => 'office']);
    Skill::factory()->create(['category' => 'design']);

    $grouped = app(SkillChecklistService::class)->grouped();

    expect($grouped)->toBeInstanceOf(Collection::class)
        ->and($grouped->keys()->all())->toBe(['design', 'office']);
});
