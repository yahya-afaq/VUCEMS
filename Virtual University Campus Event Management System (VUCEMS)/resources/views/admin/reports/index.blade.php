@extends('layouts.app')

@section('title', 'Reports - VUCEMS')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Reports & Analytics</h4>
            <p class="text-muted mb-0">Generate and view comprehensive reports</p>
        </div>
        <a href="{{ route('admin.analytics') }}" class="btn btn-outline-primary">
            <i class="fas fa-chart-line me-1"></i>View Analytics
        </a>
    </div>

    <!-- Reports Grid -->
    <div class="row">
        <!-- Events Report -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Events Report
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">Event Statistics</div>
                            <p class="text-muted small mt-2 mb-0">
                                View event creation, status, and participation trends.
                            </p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('admin.reports.events') }}" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Users Report -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Users Report
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">User Statistics</div>
                            <p class="text-muted small mt-2 mb-0">
                                Analyze user registrations and role distributions.
                            </p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('admin.reports.users') }}" class="btn btn-success btn-sm w-100">
                        <i class="fas fa-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Registrations Report -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Registrations
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">Registration Stats</div>
                            <p class="text-muted small mt-2 mb-0">
                                Track event registrations and attendance patterns.
                            </p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('admin.reports.registrations') }}" class="btn btn-info btn-sm w-100">
                        <i class="fas fa-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Analytics Dashboard -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Analytics
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">Full Analytics</div>
                            <p class="text-muted small mt-2 mb-0">
                                Complete analytics with charts and visualizations.
                            </p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-pie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('admin.analytics') }}" class="btn btn-warning btn-sm w-100">
                        <i class="fas fa-eye me-1"></i>View Analytics
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2 text-primary"></i>Quick Overview
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Select a report type above to view detailed analytics and generate reports.
                        The Analytics page provides comprehensive charts and data visualizations.
                    </p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Tip:</strong> For the most comprehensive analytics experience, visit the 
                        <a href="{{ route('admin.analytics') }}" class="alert-link">Analytics Dashboard</a>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
