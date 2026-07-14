@extends('layouts.crm')

@section('title', 'Tasks')
@section('page-title', 'Tasks')
@section('page-subtitle', 'Track assignments and deadlines')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tasks</li>
@endsection

@section('page-actions')
    <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Task</a>
@endsection

@section('content')
@php $users = \App\Models\User::orderBy('name')->get(['id','name']); @endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm"><option value="">All</option>@foreach(['pending','in_progress','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Priority</label>
            <select name="priority" class="form-select form-select-sm"><option value="">All</option>@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" @selected(request('priority')===$p)>{{ ucfirst($p) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Assigned To</label>
            <select name="assigned_to" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('assigned_to')==$u->id)>{{ $u->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Title</th><th>Status</th><th>Priority</th><th>Assigned</th><th>Deadline</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td><a href="{{ route('tasks.show', $task) }}" class="fw-semibold text-decoration-none">{{ $task->title }}</a></td>
                    <td><x-status-badge :status="$task->status" /></td>
                    <td><x-status-badge :status="$task->priority" /></td>
                    <td>{{ $task->assignee?->name ?? '—' }}</td>
                    <td>{{ $task->deadline?->format('M d, Y H:i') ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No tasks found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($tasks->hasPages())<div class="p-3 border-top">{{ $tasks->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
