@extends('layouts.guest')

@section('title', 'Register - VUCEMS')

@section('content')
<!-- Info Alert -->
<div class="alert alert-info alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
    <i class="fas fa-info-circle me-2"></i>
    <div>
        <strong>Note:</strong> New accounts are registered as <strong>Student</strong> role.
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="mb-3">
        <label for="name" class="form-label">
            <i class="fas fa-user me-1 text-primary"></i> Full Name
        </label>
        <input type="text" 
               class="form-control form-control-lg {{ $errors->has('name') ? 'is-invalid' : '' }}" 
               id="name" 
               name="name" 
               value="{{ old('name') }}" 
               required 
               autofocus
               placeholder="Enter your full name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1 text-primary"></i> Email Address
        </label>
        <input type="email" 
               class="form-control form-control-lg {{ $errors->has('email') ? 'is-invalid' : '' }}" 
               id="email" 
               name="email" 
               value="{{ old('email') }}" 
               required 
               placeholder="Enter your email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-1 text-primary"></i> Password
        </label>
        <div class="input-group">
            <input type="password" 
                   class="form-control form-control-lg {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                   id="password" 
                   name="password" 
                   required 
                   placeholder="Create a password">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="fas fa-eye"></i>
            </button>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <small class="text-muted">
            <i class="fas fa-shield-alt me-1"></i>
            Minimum 8 characters recommended
        </small>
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
               placeholder="Confirm your password">
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Account Type (Read Only) -->
    <div class="mb-4">
        <label class="form-label">
            <i class="fas fa-user-tag me-1 text-primary"></i> Account Type
        </label>
        <div class="input-group">
            <span class="input-group-text bg-primary text-white">
                <i class="fas fa-user-graduate"></i>
            </span>
            <input type="text" 
                   class="form-control bg-light fw-bold" 
                   value="Student" 
                   readonly>
            <span class="input-group-text bg-light">
                <i class="fas fa-check-circle text-success"></i>
            </span>
        </div>
        <small class="text-muted">
            <i class="fas fa-info-circle me-1"></i>
            Contact admin for Organizer or Admin access
        </small>
    </div>

    <!-- Submit Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-user-plus me-2"></i>Create Account
        </button>
    </div>
</form>

<!-- Terms -->
<div class="mt-4 text-center">
    <small class="text-muted">
        By creating an account, you agree to our 
        <a href="#" class="text-primary">Terms of Service</a> and 
        <a href="#" class="text-primary">Privacy Policy</a>.
    </small>
</div>
@endsection

@section('footer')
<span class="text-muted">Already have an account?</span>
<a href="{{ route('login') }}" class="fw-bold ms-1">
    Login here
</a>
@endsection

@push('scripts')
<script>
    // Toggle password visibility
    document.getElementById('togglePassword')?.addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>
@endpush
