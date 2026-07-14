@extends('layouts.crm')

@section('title', 'Meetings')
@section('page-title', 'Meetings')
@section('page-subtitle', 'Schedule and track meetings')

@section('breadcrumb')
    <li class="breadcrumb-item active">Meetings</li>
@endsection

@section('page-actions')
    <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Schedule Meeting</a>
@endsection

@section('content')
@php $users = \App\Models\User::orderBy('name')->get(['id','name']); @endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm"><option value="">All</option>@foreach(['scheduled','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Organizer</label>
            <select name="organizer_id" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('organizer_id')==$u->id)>{{ $u->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Title</th><th>Starts</th><th>Ends</th><th>Organizer</th><th>Status</th><th>Location</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($meetings as $meeting)
                <tr>
                    <td><a href="{{ route('meetings.show', $meeting) }}" class="fw-semibold text-decoration-none">{{ $meeting->title }}</a></td>
                    <td>{{ $meeting->starts_at?->format('M d, Y H:i') }}</td>
                    <td>{{ $meeting->ends_at?->format('M d, Y H:i') ?? '—' }}</td>
                    <td>{{ $meeting->organizer?->name ?? '—' }}</td>
                    <td><x-status-badge :status="$meeting->status" /></td>
                    <td>{{ $meeting->location ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No meetings found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($meetings->hasPages())<div class="p-3 border-top">{{ $meetings->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
