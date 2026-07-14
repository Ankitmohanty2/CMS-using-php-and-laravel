<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\Task\AddTaskCommentRequest;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Task;
use App\Models\TaskComment;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected TaskService $taskService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Task::class);

        $tasks = $this->taskService->list(
            $this->filters($request, ['search', 'status', 'priority', 'assigned_to', 'taskable_type', 'taskable_id', 'deadline_from', 'deadline_to', 'sort', 'direction']),
            $this->perPage($request)
        );

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        $this->authorize('create', Task::class);

        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->authorize('create', Task::class);

        $this->taskService->create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        $task->load(['assignee:id,name', 'creator:id,name', 'taskable', 'comments.user:id,name']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $this->taskService->update($task, $request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->delete($task);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    public function addComment(AddTaskCommentRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        TaskComment::query()->create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'comment' => $request->validated('comment'),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Comment added successfully.');
    }
}
