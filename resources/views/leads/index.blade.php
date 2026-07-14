@extends('layouts.crm')

@section('title', 'Leads')
@section('page-title', 'Leads')
@section('page-subtitle', 'Track and convert sales leads')

@section('breadcrumb')
    <li class="breadcrumb-item active">Leads</li>
@endsection

@section('page-actions')
    <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Lead</a>
@endsection

@section('content')
@php
    $users = \App\Models\User::orderBy('name')->get(['id','name']);
    $companies = \App\Models\Company::orderBy('name')->get(['id','name']);
    $sources = ['website','facebook','instagram','linkedin','referral','advertisement','walk_in','email','phone'];
    $statuses = ['new','contacted','qualified','proposal','negotiation','won','lost'];
@endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm"><option value="">All</option>@foreach($statuses as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Source</label>
            <select name="source" class="form-select form-select-sm"><option value="">All</option>@foreach($sources as $s)<option value="{{ $s }}" @selected(request('source')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Owner</label>
            <select name="owner_id" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('owner_id')==$u->id)>{{ $u->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Company</label>
            <select name="company_id" class="form-select form-select-sm"><option value="">All</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(request('company_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Title</th><th>Contact</th><th>Status</th><th>Source</th><th>Owner</th><th>Value</th><th>Follow-up</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($leads as $lead)
                <tr>
                    <td><a href="{{ route('leads.show', $lead) }}" class="fw-semibold text-decoration-none">{{ $lead->title }}</a>@if($lead->converted_at)<span class="badge text-bg-success ms-1">Converted</span>@endif</td>
                    <td>{{ $lead->name }}<br><small class="text-muted">{{ $lead->email }}</small></td>
                    <td><x-status-badge :status="$lead->status" /></td>
                    <td>{{ $lead->source ? ucfirst(str_replace('_',' ',$lead->source)) : '—' }}</td>
                    <td>{{ $lead->owner?->name ?? '—' }}</td>
                    <td>{{ $lead->estimated_value ? format_currency($lead->estimated_value) : '—' }}</td>
                    <td>{{ $lead->follow_up_date?->format('M d, Y') ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No leads found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($leads->hasPages())<div class="p-3 border-top">{{ $leads->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
