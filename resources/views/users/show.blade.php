@extends('layouts.crm')

@section('title', $user->name)
@section('page-title', $user->name)
@section('page-subtitle', $user->email)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('page-actions')
    <form action="{{ route('users.toggle-status', $user) }}" method="POST" class="d-inline">@csrf
        <button type="submit" class="btn btn-outline-warning btn-sm">{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}</button>
    </form>
    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-soft p-3">
            <h5 class="mb-3">Profile</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Status</dt><dd class="col-7"><x-status-badge :status="$user->status" /></dd>
                <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $user->phone ?? '—' }}</dd>
                <dt class="col-5 text-muted">Roles</dt><dd class="col-7">@forelse($user->roles as $role)<span class="badge badge-soft me-1">{{ $role->name }}</span>@empty — @endforelse</dd>
                <dt class="col-5 text-muted">Last Login</dt><dd class="col-7">{{ $user->last_login_at?->format('M d, Y H:i') ?? '—' }}</dd>
                <dt class="col-5 text-muted">2FA</dt><dd class="col-7">{{ $user->two_factor_enabled ? 'Enabled' : 'Disabled' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-soft p-3">
            <h5 class="mb-3">Reset Password</h5>
            <form method="POST" action="{{ route('users.reset-password', $user) }}">@csrf
                <div class="row g-2">
                    <div class="col-md-6"><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="New password" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required></div>
                    <div class="col-12"><button type="submit" class="btn btn-warning btn-sm">Reset Password</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
