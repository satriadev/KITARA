<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResolveReportRequest;
use App\Models\ContentReport;
use App\Services\Community\ReportModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ReportModerationController extends Controller
{
    public function queue(Request $request, ReportModerationService $moderation): View
    {
        $search = $request->query('q');
        $keyword = is_string($search) ? $search : null;

        return view('admin.reports.open')
            ->with('reports', $moderation->openReports($keyword))
            ->with('search', $keyword ?? '');
    }

    public function uphold(ResolveReportRequest $request, ReportModerationService $moderation, ContentReport $report): RedirectResponse
    {
        $moderation->uphold($report, $request->user());

        return redirect()->route('admin.reports.open')
            ->with('success', 'Laporan ditindaklanjuti, konten berhasil dihapus.');
    }

    public function dismiss(ResolveReportRequest $request, ReportModerationService $moderation, ContentReport $report): RedirectResponse
    {
        $moderation->dismiss($report, $request->user());

        return redirect()->route('admin.reports.open')
            ->with('success', 'Laporan berhasil diabaikan.');
    }
}
