@extends('layouts.crm')

@section('title', 'Profile')
@section('page-title', 'Profile')
@section('page-subtitle', 'Manage your account settings')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profile</li>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-soft p-4">
            <h5 class="mb-3">Profile Information</h5>
            <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>
            <form method="post" action="{{ route('profile.update') }}">@csrf @method('patch')
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <p class="small text-muted mt-2">Your email is unverified. <button form="send-verification" class="btn btn-link btn-sm p-0">Resend verification</button></p>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Save Profile</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-soft p-4 mb-3">
            <h5 class="mb-3">Update Password</h5>
            <form method="post" action="{{ route('password.update') }}">@csrf @method('put')
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                    @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                    @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Update Password</button>
            </form>
        </div>
        <div class="card-soft p-4 border-danger">
            <h5 class="mb-3 text-danger">Delete Account</h5>
            <form method="post" action="{{ route('profile.destroy') }}">@csrf @method('delete')
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Confirm your password">
                    @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-danger btn-sm" data-confirm="Delete your account permanently?">Delete Account</button>
            </form>
        </div>
    </div>
</div>
@endsection
