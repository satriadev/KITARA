<?php

declare(strict_types=1);

use App\Enums\ContentReportStatus;
use App\Enums\ReportAction;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Post;
use App\Models\User;
use App\Services\Community\ReportService;

it('stores an open report against a post', function () {
    $reporter = User::factory()->create();
    $post = Post::factory()->create();

    $report = app(ReportService::class)->report($reporter, $post, 'Konten penipuan');

    expect($report->reporter_id)->toBe($reporter->id)
        ->and($report->reportable_type)->toBe($post->getMorphClass())
        ->and($report->reportable_id)->toBe($post->id)
        ->and($report->reason)->toBe('Konten penipuan')
        ->and($report->status)->toBe(ContentReportStatus::Open)
        ->and($report->handled_by)->toBeNull()
        ->and($report->handled_at)->toBeNull();
});

it('stores an open report against a comment', function () {
    $reporter = User::factory()->create();
    $comment = Comment::factory()->create();

    $report = app(ReportService::class)->report($reporter, $comment, 'Komentar kasar');

    expect($report->reportable->is($comment))->toBeTrue()
        ->and($report->status)->toBe(ContentReportStatus::Open);
});

it('rejects an empty report reason', function () {
    $reporter = User::factory()->create();
    $post = Post::factory()->create();

    app(ReportService::class)->report($reporter, $post, '   ');
})->throws(InvalidArgumentException::class, 'Alasan laporan tidak boleh kosong.');

it('rejects reporting own post or comment', function () {
    $author = User::factory()->create();
    $post = Post::factory()->for($author)->create();
    $comment = Comment::factory()->for($post)->for($author)->create();

    app(ReportService::class)->report($author, $post, 'Alasan apa pun');
})->throws(InvalidArgumentException::class, 'Anda tidak dapat melaporkan konten sendiri.');

it('rejects reporting own comment', function () {
    $author = User::factory()->create();
    $comment = Comment::factory()->for($author)->create();

    app(ReportService::class)->report($author, $comment, 'Alasan apa pun');
})->throws(InvalidArgumentException::class, 'Anda tidak dapat melaporkan konten sendiri.');

it('rejects a report against unsupported content', function () {
    $reporter = User::factory()->create();
    $other = User::factory()->create();

    app(ReportService::class)->report($reporter, $other, 'Alasan apa pun');
})->throws(InvalidArgumentException::class, 'Konten ini tidak dapat dilaporkan.');

it('marks a report as actioned with the handling admin and time', function () {
    $admin = User::factory()->admin()->create();
    $report = ContentReport::factory()->create(['status' => ContentReportStatus::Open]);

    $resolved = app(ReportService::class)->resolve($report, $admin, ReportAction::Actioned);

    expect($resolved->status)->toBe(ContentReportStatus::Actioned)
        ->and($resolved->handled_by)->toBe($admin->id)
        ->and($resolved->handled_at)->not->toBeNull();
});

it('marks a report as dismissed', function () {
    $admin = User::factory()->admin()->create();
    $report = ContentReport::factory()->create(['status' => ContentReportStatus::Open]);

    $resolved = app(ReportService::class)->resolve($report, $admin, ReportAction::Dismissed);

    expect($resolved->status)->toBe(ContentReportStatus::Dismissed);
});

it('rejects resolving a report that was already handled', function () {
    $admin = User::factory()->admin()->create();
    $report = ContentReport::factory()->create(['status' => ContentReportStatus::Dismissed]);

    app(ReportService::class)->resolve($report, $admin, ReportAction::Actioned);
})->throws(InvalidArgumentException::class, 'Laporan ini sudah ditangani.');
