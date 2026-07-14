@extends('layouts.crm')

@section('title', 'Activities')
@section('page-title', 'Activity Log')
@section('page-subtitle', 'System-wide audit trail')

@section('breadcrumb')
    <li class="breadcrumb-item active">Activities</li>
@endsection

@section('content')
@php $users = \App\Models\User::orderBy('name')->get(['id','name']); @endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Module</label><input type="text" name="module" value="{{ request('module') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Action</label><input type="text" name="action" value="{{ request('action') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">User</label>
            <select name="user_id" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm"></div>
        <div class="col-12"><button type="submit" class="btn btn-primary btn-sm">Filter</button> <a href="{{ route('activities.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>User</th><th>Action</th><th>Module</th><th>Description</th><th>When</th></tr></thead>
            <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td>{{ $activity->user?->name ?? 'System' }}</td>
                    <td><span class="badge badge-soft">{{ $activity->action }}</span></td>
                    <td>{{ $activity->module }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($activity->description, 80) }}</td>
                    <td>{{ $activity->created_at?->format('M d, Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No activities found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($activities->hasPages())<div class="p-3 border-top">{{ $activities->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
