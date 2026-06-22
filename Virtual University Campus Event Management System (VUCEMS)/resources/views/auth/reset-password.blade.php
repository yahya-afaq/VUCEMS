@extends('layouts.guest')

@section('title', 'Reset Password - VUCEMS')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-lock-open fa-3x text-primary mb-3"></i>
    <h5 class="mb-2">Reset Your Password</h5>
    <p class="text-muted small">
        Enter your new password below.
    </p>
</div>

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1 text-primary"></i> Email Address
        </label>
        <input type="email" 
               class="form-control form-control-lg {{ $errors->has('email') ? 'is-invalid' : '' }}" 
               id="email" 
               name="email" 
               value="{{ old('email', $request->email) }}" 
               required 
               autofocus
               placeholder="Enter your email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-1 text-primary"></i> New Password
        </label>
        <input type="password" 
               class="form-control form-control-lg {{ $errors->has('password') ? 'is-invalid' : '' }}" 
               id="password" 
               name="password" 
               required 
               placeholder="Enter new password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="mb-4">
        <label for="password_confirmation" class="form-label">
            <i class="fas fa-lock me-1 text-primary"></i> Confirm Password
        </label>
        <input type="password" 
               class="form-control form-control-lg {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}" 
               id="password_confirmation" 
               name="password_confirmation" 
               required 
               placeholder="Confirm new password">
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Submit Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-save me-2"></i>Reset Password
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
