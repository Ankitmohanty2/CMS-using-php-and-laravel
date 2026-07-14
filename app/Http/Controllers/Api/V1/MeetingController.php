<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Meeting\StoreMeetingRequest;
use App\Http\Requests\Meeting\UpdateMeetingRequest;
use App\Http\Resources\MeetingResource;
use App\Models\Meeting;
use App\Services\MeetingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MeetingController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected MeetingService $meetingService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Meeting::class);

        $meetings = $this->meetingService->list(
            $this->filters($request, ['search', 'status', 'organizer_id', 'meetingable_type', 'meetingable_id', 'date_from', 'date_to', 'upcoming', 'sort', 'direction']),
            $this->perPage($request)
        );

        return MeetingResource::collection($meetings);
    }

    public function store(StoreMeetingRequest $request): JsonResponse
    {
        $this->authorize('create', Meeting::class);

        $meeting = $this->meetingService->create($request->validated());

        return response()->json([
            'message' => 'Meeting created successfully.',
            'data' => new MeetingResource($meeting),
        ], 201);
    }

    public function show(Meeting $meeting): MeetingResource
    {
        $this->authorize('view', $meeting);

        $meeting->load(['organizer:id,name', 'creator:id,name', 'meetingable', 'attendees:id,name']);

        return new MeetingResource($meeting);
    }

    public function update(UpdateMeetingRequest $request, Meeting $meeting): JsonResponse
    {
        $this->authorize('update', $meeting);

        $updated = $this->meetingService->update($meeting, $request->validated());

        return response()->json([
            'message' => 'Meeting updated successfully.',
            'data' => new MeetingResource($updated),
        ]);
    }

    public function destroy(Meeting $meeting): JsonResponse
    {
        $this->authorize('delete', $meeting);

        $this->meetingService->delete($meeting);

        return response()->json(['message' => 'Meeting deleted successfully.']);
    }
}
