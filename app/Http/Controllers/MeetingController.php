<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\Meeting\StoreMeetingRequest;
use App\Http\Requests\Meeting\UpdateMeetingRequest;
use App\Models\Meeting;
use App\Services\MeetingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MeetingController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected MeetingService $meetingService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Meeting::class);

        $meetings = $this->meetingService->list(
            $this->filters($request, ['search', 'status', 'organizer_id', 'meetingable_type', 'meetingable_id', 'date_from', 'date_to', 'upcoming', 'sort', 'direction']),
            $this->perPage($request)
        );

        return view('meetings.index', compact('meetings'));
    }

    public function create(): View
    {
        $this->authorize('create', Meeting::class);

        return view('meetings.create');
    }

    public function store(StoreMeetingRequest $request): RedirectResponse
    {
        $this->authorize('create', Meeting::class);

        $this->meetingService->create($request->validated());

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting created successfully.');
    }

    public function show(Meeting $meeting): View
    {
        $this->authorize('view', $meeting);

        $meeting->load(['organizer:id,name', 'creator:id,name', 'meetingable', 'attendees:id,name']);

        return view('meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting): View
    {
        $this->authorize('update', $meeting);

        $meeting->load('attendees:id,name');

        return view('meetings.edit', compact('meeting'));
    }

    public function update(UpdateMeetingRequest $request, Meeting $meeting): RedirectResponse
    {
        $this->authorize('update', $meeting);

        $this->meetingService->update($meeting, $request->validated());

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting updated successfully.');
    }

    public function destroy(Meeting $meeting): RedirectResponse
    {
        $this->authorize('delete', $meeting);

        $this->meetingService->delete($meeting);

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting deleted successfully.');
    }
}
