@extends('layouts.guest-crm')

@section('title', 'Verify Email')
@section('auth-title', 'Verify your email')
@section('auth-subtitle', 'Thanks for signing up! Please verify your email address.')

@section('content')
<p class="text-muted small">
    Before getting started, please verify your email address by clicking the link we just emailed to you.
    If you didn't receive the email, we will gladly send you another.
</p>

@if (session('status') === 'verification-link-sent')
    <div class="alert alert-success py-2 small">A new verification link has been sent to your email address.</div>
@endif

<div class="d-flex flex-wrap gap-2 mt-3">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-sm">Resend Verification Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">Log Out</button>
    </form>
</div>
@endsection
