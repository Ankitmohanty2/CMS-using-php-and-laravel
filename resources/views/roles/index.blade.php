@extends('layouts.crm')

@section('title', 'Roles')
@section('page-title', 'Roles & Permissions')
@section('page-subtitle', 'Manage access control')

@section('breadcrumb')
    <li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')
<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Role</th><th>Users</th><th>Permissions</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($roles as $role)
                <tr>
                    <td class="fw-semibold text-capitalize">{{ $role->name }}</td>
                    <td><span class="badge text-bg-secondary">{{ $role->users_count }}</span></td>
                    <td><span class="text-muted small">{{ $role->permissions->count() }} permissions</span></td>
                    <td class="text-end"><a href="{{ route('roles.edit', $role) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit Permissions</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No roles found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
