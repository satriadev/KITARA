<?php

declare(strict_types=1);

namespace App\Services\Community;

use App\Enums\ContentReportStatus;
use App\Enums\ReportAction;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use App\Services\Events\EvidenceStorageService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ReportModerationService
{
    public function __construct(
        private ReportService $reports,
        private PostService $posts,
        private EvidenceStorageService $evidence,
    ) {}

    /**
     * Open reports in the admin queue (F7-A4). Oldest first so the
     * longest-waiting reports are handled first; the keyword matches the
     * report reason or the reporter name.
     *
     * @return LengthAwarePaginator<int, ContentReport>
     */
    public function openReports(?string $search = null): LengthAwarePaginator
    {
        $keyword = $search === null ? '' : trim($search);

        return ContentReport::query()
            ->where('status', ContentReportStatus::Open)
            ->when($keyword !== '', fn ($query) => $query->where(function ($query) use ($keyword): void {
                $query->where('reason', 'like', "%{$keyword}%")
                    ->orWhereHas('reporter', fn ($query) => $query->where('name', 'like', "%{$keyword}%"));
            }))
            ->with(['reporter', 'reportable'])
            ->oldest()
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Uphold a report: record the decision, then remove the reported
     * content (post or comment deleted, event taken down). Deleting a
     * post or event also removes its reports (model deleting hook), so
     * any sibling open reports on the same content leave the queue too.
     */
    public function uphold(ContentReport $report, User $admin): void
    {
        $this->reports->resolve($report, $admin, ReportAction::Actioned);
        $this->removeReportedContent($report);
    }

    /** Dismiss a report: record the decision and keep the content. */
    public function dismiss(ContentReport $report, User $admin): void
    {
        $this->reports->resolve($report, $admin, ReportAction::Dismissed);
    }

    private function removeReportedContent(ContentReport $report): void
    {
        $reportable = $report->reportable;

        if ($reportable instanceof Post) {
            $this->posts->deletePost($reportable);
        } elseif ($reportable instanceof Comment) {
            $this->posts->deleteComment($reportable);
        } elseif ($reportable instanceof Event) {
            $this->evidence->deletePath($reportable->evidence_path);
            $reportable->delete();
        }
    }
}
