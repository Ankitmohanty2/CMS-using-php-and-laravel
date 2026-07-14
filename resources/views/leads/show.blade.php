@extends('layouts.crm')

@section('title', $lead->title)
@section('page-title', $lead->title)
@section('page-subtitle', $lead->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
    <li class="breadcrumb-item active">{{ $lead->title }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('leads.edit', $lead) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    @if(!$lead->converted_at)
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#convertModal"><i class="bi bi-person-check me-1"></i>Convert</button>
    @endif
    <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
@php $users = \App\Models\User::orderBy('name')->get(['id','name']); $companies = \App\Models\Company::orderBy('name')->get(['id','name']); @endphp

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-soft p-3">
            <h5 class="mb-3">Lead Details</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Status</dt><dd class="col-7"><x-status-badge :status="$lead->status" /></dd>
                <dt class="col-5 text-muted">Contact</dt><dd class="col-7">{{ $lead->name }}</dd>
                <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $lead->email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $lead->phone ?? '—' }}</dd>
                <dt class="col-5 text-muted">Source</dt><dd class="col-7">{{ $lead->source ? ucfirst(str_replace('_',' ',$lead->source)) : '—' }}</dd>
                <dt class="col-5 text-muted">Score</dt><dd class="col-7">{{ $lead->score ?? '—' }}</dd>
                <dt class="col-5 text-muted">Est. Value</dt><dd class="col-7">{{ $lead->estimated_value ? format_currency($lead->estimated_value) : '—' }}</dd>
                <dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $lead->owner?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Company</dt><dd class="col-7">@if($lead->company)<a href="{{ route('companies.show', $lead->company) }}">{{ $lead->company->name }}</a>@else{{ $lead->company_name ?? '—' }}@endif</dd>
                <dt class="col-5 text-muted">Follow-up</dt><dd class="col-7">{{ $lead->follow_up_date?->format('M d, Y') ?? '—' }}</dd>
                <dt class="col-5 text-muted">Converted</dt><dd class="col-7">@if($lead->converted_at){{ $lead->converted_at->format('M d, Y') }} @if($lead->customer)<a href="{{ route('customers.show', $lead->customer) }}">View customer</a>@endif @else — @endif</dd>
            </dl>
            @if($lead->notes)<hr><p class="small mb-0">{{ $lead->notes }}</p>@endif
        </div>
    </div>
</div>

@if(!$lead->converted_at)
<div class="modal fade" id="convertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('leads.convert', $lead) }}">@csrf
                <div class="modal-header"><h5 class="modal-title">Convert Lead to Customer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" value="{{ old('name', $lead->name) }}" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $lead->email) }}" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $lead->phone) }}" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Company</label>
                        <select name="company_id" class="form-select"><option value="">—</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id', $lead->company_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
                    </div>
                    <div class="mb-3"><label class="form-label">Status</label>
                        <select name="status" class="form-select">@foreach(['active','inactive','prospect'] as $s)<option value="{{ $s }}" @selected(old('status','active')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
                    </div>
                    <div class="mb-3"><label class="form-label">Assigned To</label>
                        <select name="assigned_to" class="form-select"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select>
                    </div>
                    <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" rows="2" class="form-control">{{ old('notes', $lead->notes) }}</textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Convert to Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
