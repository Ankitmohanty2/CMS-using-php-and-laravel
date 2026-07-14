@extends('layouts.crm')

@section('title', $customer->name)
@section('page-title', $customer->name)
@section('page-subtitle', 'Customer profile & activity')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
    <li class="breadcrumb-item active">{{ $customer->name }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash me-1"></i>Delete</button>
    </form>
@endsection

@section('content')
@php
    $customerNotes = $customer->notes()->with('user:id,name')->latest()->limit(10)->get();
    $customerLeads = $customer->leads()->with('owner:id,name')->latest()->limit(10)->get();
    $activities = $customer->activities()->with('user:id,name')->latest()->limit(15)->get();
@endphp

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-soft p-3">
            <h5 class="mb-3">Details</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Status</dt>
                <dd class="col-7"><x-status-badge :status="$customer->status" /></dd>
                <dt class="col-5 text-muted">Email</dt>
                <dd class="col-7">{{ $customer->email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Phone</dt>
                <dd class="col-7">{{ $customer->phone ?? '—' }}</dd>
                <dt class="col-5 text-muted">Company</dt>
                <dd class="col-7">
                    @if($customer->company)
                        <a href="{{ route('companies.show', $customer->company) }}">{{ $customer->company->name }}</a>
                    @else — @endif
                </dd>
                <dt class="col-5 text-muted">Website</dt>
                <dd class="col-7">{{ $customer->website ?? '—' }}</dd>
                <dt class="col-5 text-muted">Industry</dt>
                <dd class="col-7">{{ $customer->industry ?? '—' }}</dd>
                <dt class="col-5 text-muted">Location</dt>
                <dd class="col-7">{{ collect([$customer->city, $customer->country])->filter()->join(', ') ?: '—' }}</dd>
                <dt class="col-5 text-muted">Assigned To</dt>
                <dd class="col-7">{{ $customer->assignedUser?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Source</dt>
                <dd class="col-7">{{ $customer->source ?? '—' }}</dd>
                <dt class="col-5 text-muted">Created By</dt>
                <dd class="col-7">{{ $customer->creator?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Created</dt>
                <dd class="col-7">{{ $customer->created_at?->format('M d, Y') }}</dd>
            </dl>
            @if($customer->notes)
                <hr>
                <h6>Internal Notes</h6>
                <p class="small text-muted mb-0">{{ $customer->notes }}</p>
            @endif
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-soft p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Activity Timeline</h5>
                <a href="{{ route('activities.index', ['search' => $customer->name]) }}" class="small">View all</a>
            </div>
            <div class="timeline">
                @forelse($activities as $activity)
                    <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                        <div class="flex-shrink-0">
                            <span class="badge badge-soft">{{ $activity->action }}</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small">{{ $activity->description }}</div>
                            <div class="text-muted small">{{ $activity->user?->name ?? 'System' }} · {{ $activity->created_at?->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card-soft p-3 h-100">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="mb-0">Notes</h5>
                        <a href="{{ route('notes.create') }}?notable_type={{ urlencode('App\Models\Customer') }}&notable_id={{ $customer->id }}" class="small">Add note</a>
                    </div>
                    @forelse($customerNotes as $note)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $note->title ?? 'Untitled' }}</div>
                            <p class="small mb-1">{{ \Illuminate\Support\Str::limit($note->content, 120) }}</p>
                            <div class="text-muted small">{{ $note->user?->name }} · {{ $note->created_at?->diffForHumans() }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No notes yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-soft p-3 h-100">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="mb-0">Leads</h5>
                        <a href="{{ route('leads.index', ['search' => $customer->name]) }}" class="small">View all</a>
                    </div>
                    @forelse($customerLeads as $lead)
                        <a href="{{ route('leads.show', $lead) }}" class="d-block mb-3 pb-3 border-bottom text-decoration-none">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $lead->title }}</strong>
                                <x-status-badge :status="$lead->status" />
                            </div>
                            <small class="text-muted">{{ $lead->owner?->name ?? 'Unassigned' }} · {{ $lead->created_at?->diffForHumans() }}</small>
                        </a>
                    @empty
                        <p class="text-muted mb-0">No leads linked.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
