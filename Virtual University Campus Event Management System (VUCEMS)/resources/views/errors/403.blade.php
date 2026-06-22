@extends('layouts.app')

@section('title', '403 - Unauthorized')
@section('page-title', 'Access Denied')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 text-center">
        <div class="card shadow">
            <div class="card-body py-5">
                <i class="fas fa-lock fa-5x text-danger mb-4"></i>
                <h1 class="display-4 text-danger">403</h1>
                <h3 class="mb-3">Access Denied</h3>
                <p class="text-muted mb-4">
                    You do not have permission to access this page. Please contact your administrator if you believe this is an error.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>Go to Dashboard
                    </a>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Go Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
