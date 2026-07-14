@extends('layouts.guest-crm')

@section('title', 'Register')
@section('auth-title', 'Create account')
@section('auth-subtitle', 'Start managing your pipeline in minutes')

@section('content')
<form method="POST" action="{{ route('register') }}" data-loading>
    @csrf

    <div class="form-floating mb-3">
        <input id="name" type="text" name="name" value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Name" required autofocus autocomplete="name">
        <label for="name">Full name</label>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-floating mb-3">
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="Email" required autocomplete="username">
        <label for="email">Email</label>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-floating mb-3">
        <input id="password" type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Password" required autocomplete="new-password">
        <label for="password">Password</label>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-floating mb-4">
        <input id="password_confirmation" type="password" name="password_confirmation"
               class="form-control" placeholder="Confirm password" required autocomplete="new-password">
        <label for="password_confirmation">Confirm password</label>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary">Create account</button>
    </div>

    <p class="text-center small text-secondary-crm mt-4 mb-0">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
    </p>
</form>
@endsection
