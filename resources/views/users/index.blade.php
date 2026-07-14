@extends('layouts.crm')

@section('title', 'Users')
@section('page-title', 'Users')
@section('page-subtitle', 'Manage system users and access')

@section('breadcrumb')
    <li class="breadcrumb-item active">Users</li>
@endsection

@section('page-actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add User</a>
@endsection

@section('content')
<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm"><option value="">All</option>@foreach(['active','inactive'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><label class="form-label small">Role</label><input type="text" name="role" value="{{ request('role') }}" class="form-control form-control-sm" placeholder="Role name"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Roles</th><th>Last Login</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td><a href="{{ route('users.show', $user) }}" class="fw-semibold text-decoration-none">{{ $user->name }}</a></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '—' }}</td>
                    <td><x-status-badge :status="$user->status" /></td>
                    <td>@foreach($user->roles ?? [] as $role)<span class="badge badge-soft me-1">{{ $role->name }}</span>@endforeach</td>
                    <td>{{ $user->last_login_at?->diffForHumans() ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="p-3 border-top">{{ $users->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
