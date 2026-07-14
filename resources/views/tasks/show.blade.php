@extends('layouts.crm')

@section('title', $task->title)
@section('page-title', $task->title)
@section('page-subtitle', 'Task details & comments')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li>
    <li class="breadcrumb-item active">{{ $task->title }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-soft p-3">
            <h5 class="mb-3">Details</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Status</dt><dd class="col-7"><x-status-badge :status="$task->status" /></dd>
                <dt class="col-5 text-muted">Priority</dt><dd class="col-7"><x-status-badge :status="$task->priority" /></dd>
                <dt class="col-5 text-muted">Assigned To</dt><dd class="col-7">{{ $task->assignee?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Deadline</dt><dd class="col-7">{{ $task->deadline?->format('M d, Y H:i') ?? '—' }}</dd>
                <dt class="col-5 text-muted">Created By</dt><dd class="col-7">{{ $task->creator?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Linked To</dt><dd class="col-7">@if($task->taskable){{ class_basename($task->taskable_type) }} — {{ $task->taskable->name ?? $task->taskable->title ?? '#' . $task->taskable_id }}@else — @endif</dd>
            </dl>
            @if($task->description)<hr><p class="small mb-0">{{ $task->description }}</p>@endif
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-soft p-3">
            <h5 class="mb-3">Comments</h5>
            @forelse($task->comments as $comment)
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between"><strong>{{ $comment->user?->name ?? 'User' }}</strong><small class="text-muted">{{ $comment->created_at?->diffForHumans() }}</small></div>
                    <p class="small mb-0 mt-1">{{ $comment->comment }}</p>
                </div>
            @empty
                <p class="text-muted">No comments yet.</p>
            @endforelse
            <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="mt-3">@csrf
                <label class="form-label">Add Comment</label>
                <textarea name="comment" rows="3" class="form-control @error('comment') is-invalid @enderror" required>{{ old('comment') }}</textarea>
                @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <button type="submit" class="btn btn-primary btn-sm mt-2">Post Comment</button>
            </form>
        </div>
    </div>
</div>
@endsection
