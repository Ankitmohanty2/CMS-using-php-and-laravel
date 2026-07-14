@extends('layouts.crm')

@section('title', $contact->full_name)
@section('page-title', $contact->full_name)
@section('page-subtitle', 'Contact details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li>
    <li class="breadcrumb-item active">{{ $contact->full_name }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-soft p-3">
            <h5 class="mb-3">Details</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $contact->email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $contact->phone ?? '—' }}</dd>
                <dt class="col-5 text-muted">Department</dt><dd class="col-7">{{ $contact->department ?? '—' }}</dd>
                <dt class="col-5 text-muted">Designation</dt><dd class="col-7">{{ $contact->designation ?? '—' }}</dd>
                <dt class="col-5 text-muted">Primary</dt><dd class="col-7">@if($contact->is_primary)<span class="badge text-bg-success">Yes</span>@else No @endif</dd>
                <dt class="col-5 text-muted">Linked To</dt>
                <dd class="col-7">{{ class_basename($contact->contactable_type) }} @if($contact->contactable) — {{ $contact->contactable->name ?? $contact->contactable->full_name ?? '' }} @endif</dd>
                <dt class="col-5 text-muted">Created By</dt><dd class="col-7">{{ $contact->creator?->name ?? '—' }}</dd>
            </dl>
            @if($contact->notes)<hr><p class="small mb-0">{{ $contact->notes }}</p>@endif
        </div>
    </div>
</div>
@endsection
