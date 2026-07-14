@extends('layouts.crm')

@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
    <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->name }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
@php
    $companies = \App\Models\Company::orderBy('name')->get(['id', 'name']);
    $users = \App\Models\User::orderBy('name')->get(['id', 'name']);
@endphp

<div class="card-soft p-4">
    <form method="POST" action="{{ route('customers.update', $customer) }}" data-loading>
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select select2">
                    <option value="">— Select —</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" @selected(old('company_id', $customer->company_id) == $company->id)>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Website</label>
                <input type="text" name="website" value="{{ old('website', $customer->website) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Industry</label>
                <input type="text" name="industry" value="{{ old('industry', $customer->industry) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Country</label>
                <input type="text" name="country" value="{{ old('country', $customer->country) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" value="{{ old('city', $customer->city) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $customer->date_of_birth?->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" rows="2" class="form-control">{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach(['active','inactive','prospect'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $customer->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Source</label>
                <input type="text" name="source" value="{{ old('source', $customer->source) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Assigned To</label>
                <select name="assigned_to" class="form-select select2">
                    <option value="">— Unassigned —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(old('assigned_to', $customer->assigned_to) == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" rows="3" class="form-control">{{ old('notes', $customer->notes) }}</textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
