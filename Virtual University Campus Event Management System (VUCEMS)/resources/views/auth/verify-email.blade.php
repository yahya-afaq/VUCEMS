@extends('layouts.guest')

@section('title', 'Verify Email - VUCEMS')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-envelope-open-text fa-3x text-primary mb-3"></i>
    <h5 class="mb-2">Verify Your Email</h5>
    <p class="text-muted small">
        Thanks for signing up! Please verify your email address by clicking the link we sent to your inbox.
    </p>
</div>

@if(session('status') == 'verification-link-sent')
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        A new verification link has been sent to your email address.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-grid gap-2">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-lg w-100">
            <i class="fas fa-paper-plane me-2"></i>Resend Verification Email
        </button>
    </form>
</div>

<div class="text-center mt-4">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link text-muted text-decoration-none">
            <i class="fas fa-sign-out-alt me-1"></i>Log Out
        </button>
    </form>
</div>
@endsection

@section('footer')
<span class="text-muted">Need help?</span>
<a href="mailto:{{ config('mail.from.address') }}" class="fw-bold ms-1">
    Contact Support
</a>
@endsection
