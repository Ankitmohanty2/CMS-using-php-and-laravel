<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\Note\StoreNoteRequest;
use App\Http\Requests\Note\UpdateNoteRequest;
use App\Models\Note;
use App\Services\NoteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected NoteService $noteService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Note::class);

        $notes = $this->noteService->list(
            $this->filters($request, ['search', 'notable_type', 'notable_id', 'user_id', 'is_private', 'sort', 'direction']),
            $this->perPage($request)
        );

        return view('notes.index', compact('notes'));
    }

    public function create(): View
    {
        $this->authorize('create', Note::class);

        return view('notes.create');
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $this->authorize('create', Note::class);

        $this->noteService->create($request->validated());

        return redirect()
            ->route('notes.index')
            ->with('success', 'Note created successfully.');
    }

    public function show(Note $note): View
    {
        $this->authorize('view', $note);

        $note->load(['user:id,name', 'notable']);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note): View
    {
        $this->authorize('update', $note);

        return view('notes.edit', compact('note'));
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $this->noteService->update($note, $request->validated());

        return redirect()
            ->route('notes.index')
            ->with('success', 'Note updated successfully.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);

        $this->noteService->delete($note);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Note deleted successfully.');
    }
}
