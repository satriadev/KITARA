<?php

declare(strict_types=1);

namespace App\Services\Community;

use App\Enums\ContentReportStatus;
use App\Enums\ReportAction;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class ReportService
{
    public const MAX_REASON_LENGTH = 1000;

    public function report(User $reporter, Model $reportable, string $reason): ContentReport
    {
        $this->ensureReportable($reportable);
        $this->ensureNotOwnContent($reporter, $reportable);

        return ContentReport::query()->create([
            'reporter_id' => $reporter->id,
            'reportable_type' => $reportable->getMorphClass(),
            'reportable_id' => $reportable->getKey(),
            'reason' => $this->cleanReason($reason),
            'status' => ContentReportStatus::Open,
        ]);
    }

    /**
     * Record an admin decision on an open report (F7-A4). Removing the
     * reported content itself is the admin queue's job: when the action
     * is "actioned", ReportModerationService deletes it on top of this.
     */
    public function resolve(ContentReport $report, User $admin, ReportAction $action): ContentReport
    {
        if ($report->status !== ContentReportStatus::Open) {
            throw new InvalidArgumentException('Laporan ini sudah ditangani.');
        }

        $report->update([
            'status' => $action->status(),
            'handled_by' => $admin->id,
            'handled_at' => now(),
        ]);

        return $report;
    }

    private function ensureReportable(Model $reportable): void
    {
        if (! $reportable instanceof Post && ! $reportable instanceof Comment) {
            throw new InvalidArgumentException('Konten ini tidak dapat dilaporkan.');
        }
    }

    private function ensureNotOwnContent(User $reporter, Model $reportable): void
    {
        if ($reportable instanceof Post || $reportable instanceof Comment) {
            if ($reportable->user_id === $reporter->id) {
                throw new InvalidArgumentException('Anda tidak dapat melaporkan konten sendiri.');
            }
        }
    }

    private function cleanReason(string $reason): string
    {
        $cleaned = trim($reason);

        if ($cleaned === '') {
            throw new InvalidArgumentException('Alasan laporan tidak boleh kosong.');
        }

        if (mb_strlen($cleaned) > self::MAX_REASON_LENGTH) {
            throw new InvalidArgumentException('Alasan laporan maksimal 1.000 karakter.');
        }

        return $cleaned;
    }
}
