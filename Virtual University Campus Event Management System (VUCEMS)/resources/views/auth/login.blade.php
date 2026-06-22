@extends('layouts.guest')

@section('title', 'Login - VUCEMS')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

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
               autofocus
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
                   placeholder="Enter your password">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="fas fa-eye"></i>
            </button>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Remember Me & Forgot Password -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input type="checkbox" 
                   class="form-check-input" 
                   id="remember" 
                   name="remember">
            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>
        @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-primary text-decoration-none small">
                Forgot Password?
            </a>
        @endif
    </div>

    <!-- Submit Button -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt me-2"></i>Login
        </button>
    </div>
</form>

<!-- Demo Credentials -->
<div class="mt-4 p-3 bg-light rounded">
    <h6 class="text-center mb-3">
        <i class="fas fa-info-circle text-info me-1"></i> Demo Credentials
    </h6>
    <div class="row text-center small">
        <div class="col-4">
            <span class="badge bg-danger mb-1">Admin</span>
            <p class="mb-0 text-muted small">admin@vucems.com</p>
            <p class="mb-0 text-muted small">admin123</p>
        </div>
        <div class="col-4 border-start border-end">
            <span class="badge bg-success mb-1">Organizer</span>
            <p class="mb-0 text-muted small">aisha.rahman@vucems.com</p>
            <p class="mb-0 text-muted small">password</p>
        </div>
        <div class="col-4">
            <span class="badge bg-primary mb-1">Student</span>
            <p class="mb-0 text-muted small">ahmed.khan@vucems.com</p>
            <p class="mb-0 text-muted small">password</p>
        </div>
    </div>
</div>
@endsection

@section('footer')
<span class="text-muted">Don't have an account?</span>
<a href="{{ route('register') }}" class="fw-bold ms-1">
    Register here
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
