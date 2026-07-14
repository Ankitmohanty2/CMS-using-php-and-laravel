@extends('layouts.crm')

@section('title', 'Companies')
@section('page-title', 'Companies')
@section('page-subtitle', 'Manage company accounts')

@section('breadcrumb')
    <li class="breadcrumb-item active">Companies</li>
@endsection

@section('page-actions')
    <a href="{{ route('companies.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Company</a>
@endsection

@section('content')
<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, email...">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach(['active','inactive'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Industry</label>
            <input type="text" name="industry" value="{{ request('industry') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Country</label>
            <input type="text" name="country" value="{{ request('country') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm me-1">Filter</button>
            <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Industry</th><th>Country</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($companies as $company)
                <tr>
                    <td><a href="{{ route('companies.show', $company) }}" class="fw-semibold text-decoration-none">{{ $company->name }}</a></td>
                    <td>{{ $company->email ?? '—' }}</td>
                    <td>{{ $company->industry ?? '—' }}</td>
                    <td>{{ $company->country ?? '—' }}</td>
                    <td><x-status-badge :status="$company->status" /></td>
                    <td class="text-end">
                        <a href="{{ route('companies.show', $company) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('companies.edit', $company) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No companies found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($companies->hasPages())<div class="p-3 border-top">{{ $companies->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
