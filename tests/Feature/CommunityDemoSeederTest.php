<?php

declare(strict_types=1);

use App\Enums\EventStatus;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Post;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\CommunityDemoSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\SignLessonSeeder;
use Illuminate\Support\Facades\Artisan;

beforeEach(function () {
    Artisan::call('db:seed', ['--class' => DemoUserSeeder::class]);
    Artisan::call('db:seed', ['--class' => SignLessonSeeder::class]);
    Artisan::call('db:seed', ['--class' => CommunityDemoSeeder::class]);
});

it('seeds community posts, comments, and open reports from the demo pack', function () {
    expect(Post::query()->count())->toBe(6)
        ->and(Comment::query()->count())->toBe(7)
        ->and(ContentReport::query()->where('status', 'open')->count())->toBe(2)
        ->and(User::query()->where('email', 'volunteer2@kitara.test')->exists())->toBeTrue()
        ->and(User::query()->where('email', 'spam.demo@kitara.test')->exists())->toBeTrue();
});

it('seeds events in approved, pending, and revision states with participants', function () {
    $approved = Event::query()->where('status', EventStatus::Approved)->firstOrFail();
    $pending = Event::query()->where('status', EventStatus::Pending)->firstOrFail();
    $revision = Event::query()->where('status', EventStatus::RevisionRequested)->firstOrFail();

    expect($approved->participants()->count())->toBe(3)
        ->and($approved->starts_at?->isFuture())->toBeTrue()
        ->and($pending->reviews()->count())->toBe(0)
        ->and($revision->reviews()->first()?->note)->toContain('belum rinci');
});

it('renders the seeded event pages', function () {
    $applicant = User::query()->where('email', 'applicant.deaf@kitara.test')->firstOrFail();
    $approved = Event::query()->where('status', EventStatus::Approved)->firstOrFail();

    $this->actingAs($applicant)
        ->get(route('events.index'))
        ->assertOk()
        ->assertSee('Kelas Bahasa Isyarat Dasar');

    $this->get(route('events.show', $approved))
        ->assertOk()
        ->assertSee('Hubungi Penyelenggara');
});

it('seeds one quiz attempt for the deaf applicant demo account', function () {
    $attempt = QuizAttempt::query()
        ->whereHas('user', fn ($query) => $query->where('email', 'applicant.deaf@kitara.test'))
        ->firstOrFail();

    expect($attempt->total)->toBeGreaterThan(1)
        ->and($attempt->score)->toBe($attempt->total - 1);
});
