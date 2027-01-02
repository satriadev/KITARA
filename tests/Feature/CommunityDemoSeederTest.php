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
use Database\Seeders\DemoActivitySeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\SignLessonSeeder;
use Database\Seeders\SkillSeeder;
use Database\Seeders\TrainingSeeder;
use Illuminate\Support\Facades\Artisan;

beforeEach(function () {
    Artisan::call('db:seed', ['--class' => SkillSeeder::class]);
    Artisan::call('db:seed', ['--class' => TrainingSeeder::class]);
    Artisan::call('db:seed', ['--class' => SignLessonSeeder::class]);
    Artisan::call('db:seed', ['--class' => DemoUserSeeder::class]);
    Artisan::call('db:seed', ['--class' => CommunityDemoSeeder::class]);
    Artisan::call('db:seed', ['--class' => DemoActivitySeeder::class]);
});

it('seeds community posts, comments, and moderation reports from the demo pack', function () {
    expect(Post::query()->count())->toBe(12)
        ->and(Comment::query()->count())->toBe(18)
        ->and(ContentReport::query()->where('status', 'open')->count())->toBe(3)
        ->and(ContentReport::query()->where('status', 'actioned')->count())->toBe(1)
        ->and(ContentReport::query()->where('status', 'dismissed')->count())->toBe(1)
        ->and(User::query()->where('email', 'ayu@kitara.test')->exists())->toBeTrue()
        ->and(User::query()->where('email', 'spam@kitara.test')->exists())->toBeTrue();
});

it('seeds events across all lifecycle states with participants', function () {
    $approved = Event::query()->where('title', 'Kelas Bahasa Isyarat Dasar (BISINDO) untuk Pemula')->firstOrFail();
    $pendingCount = Event::query()->where('status', EventStatus::Pending)->count();
    $revision = Event::query()->where('status', EventStatus::RevisionRequested)->firstOrFail();
    $rejected = Event::query()->where('status', EventStatus::Rejected)->firstOrFail();
    $finished = Event::query()->where('status', EventStatus::Finished)->firstOrFail();

    expect($approved->participants()->count())->toBe(5)
        ->and($approved->starts_at?->isFuture())->toBeTrue()
        ->and($pendingCount)->toBe(2)
        ->and($revision->reviews()->first()?->note)->toContain('belum rinci')
        ->and($rejected->reviews()->count())->toBe(1)
        ->and($finished->starts_at?->isPast())->toBeTrue();
});

it('renders the seeded event pages', function () {
    $applicant = User::query()->where('email', 'rina@kitara.test')->firstOrFail();
    $approved = Event::query()->where('status', EventStatus::Approved)->firstOrFail();

    $this->actingAs($applicant)
        ->get(route('events.index'))
        ->assertOk()
        ->assertSee('Kelas Bahasa Isyarat Dasar');

    $this->get(route('events.show', $approved))
        ->assertOk()
        ->assertSee('Hubungi Penyelenggara');
});

it('seeds quiz attempts across multiple demo accounts', function () {
    $attempt = QuizAttempt::query()
        ->whereHas('user', fn ($query) => $query->where('email', 'rina@kitara.test'))
        ->orderBy('created_at')
        ->firstOrFail();

    expect(QuizAttempt::query()->count())->toBe(5)
        ->and($attempt->total)->toBeGreaterThan(1)
        ->and($attempt->score)->toBe($attempt->total - 1);
});
