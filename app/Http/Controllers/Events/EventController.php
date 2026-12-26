<?php

declare(strict_types=1);

namespace App\Http\Controllers\Events;

use App\Data\Events\EventData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Events\EventIndexRequest;
use App\Http\Requests\Events\StoreEventRequest;
use App\Http\Requests\Events\UpdateEventRequest;
use App\Models\Event;
use App\Services\Events\EventService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function mine(Request $request, EventService $events): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return view('events.mine')
            ->with('events', $events->forOrganizer($user));
    }

    public function index(EventIndexRequest $request, EventService $events): View
    {
        $search = $request->validated('search');
        $keyword = is_string($search) ? trim($search) : null;

        return view('events.index')
            ->with('events', $events->publiclyListed($keyword))
            ->with('search', $keyword ?? '');
    }

    public function show(Request $request, EventService $events, Event $event): View
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('view', $event), 403);

        return view('events.show')
            ->with($events->detailFor($user, $event))
            ->with('whatsappUrl', $events->whatsappUrl($event));
    }

    public function create(EventService $events): View
    {
        return $this->formView(null, $events);
    }

    public function store(StoreEventRequest $request, EventService $events): RedirectResponse
    {
        $events->create(
            $request->user(),
            EventData::fromValidated($request->validated()),
            $request->file('evidence_file'),
        );

        return redirect()->route('events.mine')
            ->with('success', 'Acara berhasil dibuat dan menunggu moderasi.');
    }

    public function edit(Request $request, EventService $events, Event $event): View
    {
        abort_unless($request->user()?->can('update', $event) === true, 403);

        return $this->formView($event, $events);
    }

    public function update(UpdateEventRequest $request, EventService $events, Event $event): RedirectResponse
    {
        $events->update(
            $event,
            EventData::fromValidated($request->validated()),
            $request->file('evidence_file'),
        );

        return redirect()->route('events.mine')
            ->with('success', 'Perubahan acara berhasil dikirim ulang dan menunggu moderasi.');
    }

    public function join(Request $request, EventService $events, Event $event): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('join', $event), 403);

        $events->join($user, $event);

        return redirect()->back()->with('success', 'Anda kini terdaftar sebagai peserta acara.');
    }

    public function leave(Request $request, EventService $events, Event $event): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $events->leave($user, $event);

        return redirect()->back()->with('success', 'Pendaftaran acara dibatalkan.');
    }

    private function formView(?Event $event, EventService $events): View
    {
        return view('events.form')
            ->with('event', $event)
            ->with($events->formOptions($event));
    }
}
