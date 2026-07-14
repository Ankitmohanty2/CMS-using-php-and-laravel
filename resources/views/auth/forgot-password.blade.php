@extends('layouts.guest-crm')

@section('title', 'Forgot Password')
@section('auth-title', 'Reset password')
@section('auth-subtitle', 'We will email you a reset link')

@section('content')
<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary">Email Reset Link</button>
    </div>

    <p class="text-center small mt-3 mb-0">
        <a href="{{ route('login') }}">Back to sign in</a>
    </p>
</form>
@endsection
