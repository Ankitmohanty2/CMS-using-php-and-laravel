@extends('layouts.crm')

@section('title', 'Customers')
@section('page-title', 'Customers')
@section('page-subtitle', 'Manage customer accounts and assignments')

@section('breadcrumb')
    <li class="breadcrumb-item active">Customers</li>
@endsection

@section('page-actions')
    <x-ui.button href="{{ route('customers.create') }}" icon="bi-plus-lg" size="sm">Add customer</x-ui.button>
@endsection

@section('content')
@php
    $companies = \App\Models\Company::orderBy('name')->get(['id', 'name']);
    $users = \App\Models\User::orderBy('name')->get(['id', 'name']);
@endphp

<x-ui.filter-bar>
    <form method="GET" action="{{ route('customers.index') }}" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, email, phone">
        </div>
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach(['active','inactive','prospect'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Company</label>
            <select name="company_id" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>{{ $company->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Assigned to</label>
            <select name="assigned_to" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected(request('assigned_to') == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <x-ui.button type="submit" size="sm" icon="bi-funnel">Filter</x-ui.button>
            <x-ui.button href="{{ route('customers.index') }}" variant="secondary" size="sm">Reset</x-ui.button>
        </div>
    </form>
</x-ui.filter-bar>

<x-ui.table>
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Company</th>
                <th>Status</th>
                <th>Assigned</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>
                        <a href="{{ route('customers.show', $customer) }}" class="fw-semibold">{{ $customer->name }}</a>
                    </td>
                    <td class="text-secondary-crm">{{ $customer->email ?? '—' }}</td>
                    <td class="text-secondary-crm">{{ $customer->phone ?? '—' }}</td>
                    <td>{{ $customer->company?->name ?? '—' }}</td>
                    <td><x-ui.badge :status="$customer->status" /></td>
                    <td>{{ $customer->assignedUser?->name ?? '—' }}</td>
                    <td class="text-end table-actions">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-light btn-sm" title="View"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-light btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm text-danger" data-confirm="Delete this customer?" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-ui.empty title="No customers found" description="Try changing filters or add a new customer." icon="bi-people">
                            <x-slot:actions>
                                <x-ui.button href="{{ route('customers.create') }}" size="sm" icon="bi-plus-lg">Add customer</x-ui.button>
                            </x-slot:actions>
                        </x-ui.empty>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if(method_exists($customers, 'hasPages') && $customers->hasPages())
        <x-slot:footer>
            {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
        </x-slot:footer>
    @endif
</x-ui.table>
@endsection
