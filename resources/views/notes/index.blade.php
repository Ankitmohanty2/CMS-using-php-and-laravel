@extends('layouts.crm')

@section('title', 'Notes')
@section('page-title', 'Notes')
@section('page-subtitle', 'Internal notes linked to records')

@section('breadcrumb')
    <li class="breadcrumb-item active">Notes</li>
@endsection

@section('page-actions')
    <a href="{{ route('notes.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Note</a>
@endsection

@section('content')
@php $users = \App\Models\User::orderBy('name')->get(['id','name']); @endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Author</label>
            <select name="user_id" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Private</label>
            <select name="is_private" class="form-select form-select-sm"><option value="">All</option><option value="1" @selected(request('is_private')==='1')>Yes</option><option value="0" @selected(request('is_private')==='0')>No</option></select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Title</th><th>Linked To</th><th>Author</th><th>Private</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($notes as $note)
                <tr>
                    <td><a href="{{ route('notes.show', $note) }}" class="fw-semibold text-decoration-none">{{ $note->title ?? \Illuminate\Support\Str::limit($note->content, 40) }}</a></td>
                    <td>{{ class_basename($note->notable_type ?? '') }} @if($note->notable) — {{ $note->notable->name ?? $note->notable->title ?? '#' . $note->notable_id }} @endif</td>
                    <td>{{ $note->user?->name ?? '—' }}</td>
                    <td>@if($note->is_private)<span class="badge text-bg-warning">Private</span>@else<span class="text-muted">No</span>@endif</td>
                    <td>{{ $note->created_at?->format('M d, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('notes.show', $note) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No notes found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($notes->hasPages())<div class="p-3 border-top">{{ $notes->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
