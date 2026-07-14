<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Note\StoreNoteRequest;
use App\Http\Requests\Note\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use App\Services\NoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NoteController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected NoteService $noteService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Note::class);

        $notes = $this->noteService->list(
            $this->filters($request, ['search', 'notable_type', 'notable_id', 'user_id', 'is_private', 'sort', 'direction']),
            $this->perPage($request)
        );

        return NoteResource::collection($notes);
    }

    public function store(StoreNoteRequest $request): JsonResponse
    {
        $this->authorize('create', Note::class);

        $note = $this->noteService->create($request->validated());

        return response()->json([
            'message' => 'Note created successfully.',
            'data' => new NoteResource($note->load(['user:id,name', 'notable'])),
        ], 201);
    }

    public function show(Note $note): NoteResource
    {
        $this->authorize('view', $note);

        $note->load(['user:id,name', 'notable']);

        return new NoteResource($note);
    }

    public function update(UpdateNoteRequest $request, Note $note): JsonResponse
    {
        $this->authorize('update', $note);

        $updated = $this->noteService->update($note, $request->validated());

        return response()->json([
            'message' => 'Note updated successfully.',
            'data' => new NoteResource($updated),
        ]);
    }

    public function destroy(Note $note): JsonResponse
    {
        $this->authorize('delete', $note);

        $this->noteService->delete($note);

        return response()->json(['message' => 'Note deleted successfully.']);
    }
}
