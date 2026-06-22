@extends('layouts.guest')

@section('title', 'Confirm Password - VUCEMS')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
    <h5 class="mb-2">Confirm Your Password</h5>
    <p class="text-muted small">
        This is a secure area. Please confirm your password before continuing.
    </p>
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <!-- Password -->
    <div class="mb-4">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-1 text-primary"></i> Password
        </label>
        <input type="password" 
               class="form-control form-control-lg {{ $errors->has('password') ? 'is-invalid' : '' }}" 
               id="password" 
               name="password" 
               required 
               autofocus
               placeholder="Enter your password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Submit Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-check-circle me-2"></i>Confirm
        </button>
    </div>
</form>
@endsection

@section('footer')
<a href="{{ route('home') }}" class="text-muted">
    <i class="fas fa-arrow-left me-1"></i>Back to Home
</a>
@endsection
