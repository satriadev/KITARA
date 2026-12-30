<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveEventRequest;
use App\Http\Requests\Admin\RejectEventRequest;
use App\Http\Requests\Admin\RevisionEventRequest;
use App\Models\Event;
use App\Services\Events\EventModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class EventModerationController extends Controller
{
    public function queue(Request $request, EventModerationService $moderation): View
    {
        $search = $request->query('q');
        $keyword = is_string($search) ? $search : null;

        return view('admin.events.queue')
            ->with('events', $moderation->pending($keyword))
            ->with('search', $keyword ?? '');
    }

    public function approve(ApproveEventRequest $request, EventModerationService $moderation, Event $event): RedirectResponse
    {
        $moderation->approve($event, $request->user(), $request->validated('note'));

        return redirect()->route('admin.events.pending')
            ->with('success', 'Acara berhasil disetujui.');
    }

    public function revision(RevisionEventRequest $request, EventModerationService $moderation, Event $event): RedirectResponse
    {
        $moderation->requestRevision($event, $request->user(), $request->validated('note'));

        return redirect()->route('admin.events.pending')
            ->with('success', 'Permintaan revisi berhasil dikirim.');
    }

    public function reject(RejectEventRequest $request, EventModerationService $moderation, Event $event): RedirectResponse
    {
        $moderation->reject($event, $request->user(), $request->validated('note'));

        return redirect()->route('admin.events.pending')
            ->with('success', 'Acara berhasil ditolak.');
    }

    public function evidence(Event $event): StreamedResponse
    {
        abort_if(blank($event->evidence_path), 404);

        return Storage::disk('verification')->download((string) $event->evidence_path);
    }
}
