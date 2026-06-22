@extends('layouts.guest')

@section('title', 'Forgot Password - VUCEMS')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-key fa-3x text-primary mb-3"></i>
    <h5 class="mb-2">Forgot Your Password?</h5>
    <p class="text-muted small">
        Enter your email address and we'll send you a link to reset your password.
    </p>
</div>

<!-- Session Status -->
@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <!-- Email Address -->
    <div class="mb-4">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1 text-primary"></i> Email Address
        </label>
        <input type="email" 
               class="form-control form-control-lg {{ $errors->has('email') ? 'is-invalid' : '' }}" 
               id="email" 
               name="email" 
               value="{{ old('email') }}" 
               required 
               autofocus
               placeholder="Enter your email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Submit Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
        </button>
    </div>
</form>
@endsection

@section('footer')
<span class="text-muted">Remember your password?</span>
<a href="{{ route('login') }}" class="fw-bold ms-1">
    Login here
</a>
@endsection
