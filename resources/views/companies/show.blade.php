@extends('layouts.crm')

@section('title', $company->name)
@section('page-title', $company->name)
@section('page-subtitle', 'Company overview')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
    <li class="breadcrumb-item active">{{ $company->name }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="stat-card"><div class="label">Customers</div><div class="value">{{ $company->customers_count ?? 0 }}</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="label">Leads</div><div class="value">{{ $company->leads_count ?? 0 }}</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="label">Deals</div><div class="value">{{ $company->deals_count ?? 0 }}</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-soft p-3">
            <h5 class="mb-3">Details</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Status</dt><dd class="col-7"><x-status-badge :status="$company->status" /></dd>
                <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $company->email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $company->phone ?? '—' }}</dd>
                <dt class="col-5 text-muted">Website</dt><dd class="col-7">{{ $company->website ?? '—' }}</dd>
                <dt class="col-5 text-muted">Industry</dt><dd class="col-7">{{ $company->industry ?? '—' }}</dd>
                <dt class="col-5 text-muted">Employees</dt><dd class="col-7">{{ $company->employees ?? '—' }}</dd>
                <dt class="col-5 text-muted">Revenue</dt><dd class="col-7">{{ $company->revenue ? format_currency($company->revenue) : '—' }}</dd>
                <dt class="col-5 text-muted">Location</dt><dd class="col-7">{{ collect([$company->city, $company->country])->filter()->join(', ') ?: '—' }}</dd>
                <dt class="col-5 text-muted">Created By</dt><dd class="col-7">{{ $company->creator?->name ?? '—' }}</dd>
            </dl>
            @if($company->description)
                <hr><p class="small mb-0">{{ $company->description }}</p>
            @endif
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-soft p-3">
            <h5 class="mb-3">Quick Links</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('customers.index', ['company_id' => $company->id]) }}" class="btn btn-outline-primary btn-sm">View Customers</a>
                <a href="{{ route('leads.index', ['company_id' => $company->id]) }}" class="btn btn-outline-primary btn-sm">View Leads</a>
                <a href="{{ route('deals.index', ['company_id' => $company->id]) }}" class="btn btn-outline-primary btn-sm">View Deals</a>
                <a href="{{ route('contacts.index', ['contactable_type' => 'App\Models\Company', 'contactable_id' => $company->id]) }}" class="btn btn-outline-primary btn-sm">View Contacts</a>
            </div>
        </div>
    </div>
</div>
@endsection
