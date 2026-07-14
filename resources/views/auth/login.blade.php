@extends('layouts.guest-crm')

@section('title', 'Sign In')
@section('auth-title', 'Welcome back')
@section('auth-subtitle', 'Sign in to continue to your workspace')

@section('content')
<form method="POST" action="{{ route('login') }}" data-loading>
    @csrf

    <div class="form-floating mb-3">
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="Email" required autofocus autocomplete="username">
        <label for="email">Email</label>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-floating mb-3">
        <input id="password" type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Password" required autocomplete="current-password">
        <label for="password">Password</label>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check mb-0">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
            <label class="form-check-label small" for="remember_me">Remember me</label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
        @endif
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary">Sign in</button>
    </div>

    @if (Route::has('register'))
        <p class="text-center small text-secondary-crm mt-4 mb-0">
            Don&apos;t have an account?
            <a href="{{ route('register') }}">Create one</a>
        </p>
    @endif
</form>
@endsection
