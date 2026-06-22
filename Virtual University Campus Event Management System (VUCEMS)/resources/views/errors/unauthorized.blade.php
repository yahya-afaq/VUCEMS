@extends('layouts.app')

@section('title', 'Unauthorized - VUCEMS')
@section('page-title', 'Access Denied')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow border-0">
            <!-- Card Header -->
            <div class="card-header bg-danger text-white text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x mb-2"></i>
                <h3 class="mb-0">Access Denied</h3>
            </div>
            
            <!-- Card Body -->
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-lock fa-5x text-danger opacity-25"></i>
                </div>
                
                <h4 class="text-danger mb-3">Unauthorized Access</h4>
                
                <p class="text-muted mb-4">
                    You do not have the required permissions to access this page. 
                    <br>
                    Please contact your administrator if you believe this is an error.
                </p>

                @auth
                <!-- Current Role Info -->
                <div class="alert alert-light border d-inline-block">
                    <h6 class="alert-heading">
                        <i class="fas fa-user-tag me-1"></i> Your Current Role
                    </h6>
                    <span class="badge {{ auth()->user()->role === 'admin' ? 'bg-danger' : (auth()->user()->role === 'organizer' ? 'bg-success' : 'bg-primary') }} fs-6">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    <p class="mb-0 mt-2 small text-muted">
                        Contact the administrator to request additional permissions.
                    </p>
                </div>
                @endauth

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center gap-3 mt-4">
                    @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i>Go to Dashboard
                    </a>
                    @else
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i>Go to Home
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                    @endauth
                </div>
            </div>
            
            <!-- Card Footer -->
            <div class="card-footer text-center py-3 bg-light">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    Error Code: 401 Unauthorized
                </small>
            </div>
        </div>

        <!-- Help Card -->
        <div class="card mt-3 border-0 shadow-sm">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-question-circle text-primary me-1"></i> Need Help?
                </h6>
                <p class="card-text small text-muted mb-0">
                    If you need access to this page, please contact your system administrator 
                    or email <a href="mailto:admin@vucems.com">admin@vucems.com</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
