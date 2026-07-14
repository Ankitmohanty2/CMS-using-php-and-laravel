@extends('layouts.crm')

@section('title', 'Contacts')
@section('page-title', 'Contacts')
@section('page-subtitle', 'People linked to customers and companies')

@section('breadcrumb')
    <li class="breadcrumb-item active">Contacts</li>
@endsection

@section('page-actions')
    <a href="{{ route('contacts.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Contact</a>
@endsection

@section('content')
@php
    $morphTypes = ['App\Models\Customer' => 'Customer', 'App\Models\Company' => 'Company'];
@endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, email...">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Linked To</label>
            <select name="contactable_type" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach($morphTypes as $type => $label)
                    <option value="{{ $type }}" @selected(request('contactable_type') === $type)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Primary</label>
            <select name="is_primary" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="1" @selected(request('is_primary') === '1')>Yes</option>
                <option value="0" @selected(request('is_primary') === '0')>No</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm me-1">Filter</button>
            <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Designation</th><th>Linked To</th><th>Primary</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($contacts as $contact)
                <tr>
                    <td><a href="{{ route('contacts.show', $contact) }}" class="fw-semibold text-decoration-none">{{ $contact->full_name }}</a></td>
                    <td>{{ $contact->email ?? '—' }}</td>
                    <td>{{ $contact->phone ?? '—' }}</td>
                    <td>{{ $contact->designation ?? '—' }}</td>
                    <td>{{ class_basename($contact->contactable_type ?? '') }} @if($contact->contactable) — {{ $contact->contactable->name ?? $contact->contactable->full_name ?? '#' . $contact->contactable_id }} @endif</td>
                    <td>@if($contact->is_primary)<span class="badge text-bg-success">Yes</span>@else<span class="text-muted">No</span>@endif</td>
                    <td class="text-end">
                        <a href="{{ route('contacts.show', $contact) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No contacts found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())<div class="p-3 border-top">{{ $contacts->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
