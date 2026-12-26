<?php

declare(strict_types=1);

use App\Enums\ContentReportStatus;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use App\Services\Community\ReportModerationService;
use Illuminate\Support\Facades\Storage;

function openContentReport(array $attributes = []): ContentReport
{
    return ContentReport::factory()->create(array_merge([
        'status' => ContentReportStatus::Open,
    ], $attributes));
}

it('lists only open reports in the queue, oldest first and searchable', function () {
    $oldest = openContentReport([
        'reporter_id' => User::factory()->create(['name' => 'Rina'])->id,
        'reason' => 'Konten penipuan',
        'created_at' => now()->subDays(2),
    ]);
    $newest = openContentReport([
        'reporter_id' => User::factory()->create(['name' => 'Budi'])->id,
        'reason' => 'Komentar kasar',
        'created_at' => now()->subDay(),
    ]);
    openContentReport([
        'reporter_id' => User::factory()->create(['name' => 'Dewi'])->id,
        'status' => ContentReportStatus::Dismissed,
        'reason' => 'Laporan lama',
        'created_at' => now()->subDays(3),
    ]);

    $service = app(ReportModerationService::class);

    expect(array_column($service->openReports()->items(), 'id'))->toBe([$oldest->id, $newest->id])
        ->and(array_column($service->openReports('kasar')->items(), 'id'))->toBe([$newest->id])
        ->and($service->openReports('lama')->total())->toBe(0);
});

it('searches the queue by reporter name', function () {
    $reporter = User::factory()->create(['name' => 'Pelapor Khusus']);
    $report = openContentReport(['reporter_id' => $reporter->id]);
    openContentReport();

    $service = app(ReportModerationService::class);

    expect(array_column($service->openReports('Khusus')->items(), 'id'))->toBe([$report->id]);
});

it('deletes the reported post when a report is upheld', function () {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->create();
    $report = openContentReport([
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
    ]);
    $sibling = openContentReport([
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
    ]);

    app(ReportModerationService::class)->uphold($report, $admin);

    // The decision is recorded on the instance before the post (and its
    // reports, via the model deleting hook) are removed.
    expect($report->status)->toBe(ContentReportStatus::Actioned)
        ->and($report->handled_by)->toBe($admin->id)
        ->and(Post::query()->find($post->id))->toBeNull()
        ->and(ContentReport::query()->find($sibling->id))->toBeNull();
});

it('deletes the reported comment and keeps the actioned report as audit trail', function () {
    $admin = User::factory()->admin()->create();
    $comment = Comment::factory()->create();
    $report = openContentReport([
        'reportable_type' => $comment->getMorphClass(),
        'reportable_id' => $comment->id,
    ]);

    app(ReportModerationService::class)->uphold($report, $admin);

    expect(Comment::query()->find($comment->id))->toBeNull()
        ->and($report->refresh()->status)->toBe(ContentReportStatus::Actioned)
        ->and($report->handled_by)->toBe($admin->id)
        ->and($report->handled_at)->not->toBeNull();
});

it('takes down the reported event and removes its evidence file', function () {
    Storage::fake('verification');
    Storage::disk('verification')->put('support.jpg', 'private evidence');

    $admin = User::factory()->admin()->create();
    $event = Event::factory()->approved()->create(['evidence_path' => 'support.jpg']);
    $report = openContentReport([
        'reportable_type' => $event->getMorphClass(),
        'reportable_id' => $event->id,
    ]);

    app(ReportModerationService::class)->uphold($report, $admin);

    expect(Event::query()->find($event->id))->toBeNull()
        ->and(Storage::disk('verification')->exists('support.jpg'))->toBeFalse();
});

it('keeps the reported content when a report is dismissed', function () {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->create();
    $report = openContentReport([
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
    ]);

    app(ReportModerationService::class)->dismiss($report, $admin);

    expect($report->refresh()->status)->toBe(ContentReportStatus::Dismissed)
        ->and($report->handled_by)->toBe($admin->id)
        ->and(Post::query()->find($post->id))->not->toBeNull();
});

it('rejects acting on a report that was already handled', function () {
    $admin = User::factory()->admin()->create();
    $report = openContentReport();

    app(ReportModerationService::class)->dismiss($report, $admin);
    app(ReportModerationService::class)->dismiss($report, $admin);
})->throws(InvalidArgumentException::class, 'Laporan ini sudah ditangani.');

it('moderates reports through the admin queue over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->create(['body' => 'Konten penipuan investasi']);
    $report = openContentReport([
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
        'reason' => 'Menawarkan investasi bodong',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.reports.open'))
        ->assertOk()
        ->assertSee('Konten penipuan investasi')
        ->assertSee('Menawarkan investasi bodong');

    $this->actingAs($admin)
        ->post(route('admin.reports.uphold', $report), [])
        ->assertRedirect(route('admin.reports.open'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    expect(Post::query()->find($post->id))->toBeNull();
});

it('dismisses reports over HTTP without deleting the content', function () {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->create();
    $report = openContentReport([
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.reports.dismiss', $report), [])
        ->assertRedirect(route('admin.reports.open'))
        ->assertSessionHasNoErrors();

    expect($report->refresh()->status)->toBe(ContentReportStatus::Dismissed)
        ->and(Post::query()->find($post->id))->not->toBeNull();
});

it('forbids acting on an already handled report over HTTP', function () {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->create();
    $report = openContentReport([
        'reportable_type' => $post->getMorphClass(),
        'reportable_id' => $post->id,
        'status' => ContentReportStatus::Dismissed,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.reports.uphold', $report), [])
        ->assertForbidden();

    expect(Post::query()->find($post->id))->not->toBeNull();
});

it('forbids non-admins from the report queue', function () {
    $general = User::factory()->general()->create();
    $report = openContentReport();

    $this->actingAs($general)
        ->get(route('admin.reports.open'))
        ->assertForbidden();

    $this->actingAs($general)
        ->post(route('admin.reports.uphold', $report), [])
        ->assertForbidden();

    $this->actingAs($general)
        ->post(route('admin.reports.dismiss', $report), [])
        ->assertForbidden();
});
