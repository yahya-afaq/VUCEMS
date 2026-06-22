@extends('layouts.app')

@section('title', 'Organizer Dashboard - VUCEMS')
@section('page-title', 'Organizer Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h4 class="mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0 opacity-75">Manage your events and track registrations from your organizer dashboard.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <!-- Total Events Created -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start-primary shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Events Created
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalEvents }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary bg-opacity-10">
                                <i class="fas fa-calendar-plus fa-lg text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start-success shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Total Registrations
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalRegistrations }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success bg-opacity-10">
                                <i class="fas fa-users fa-lg text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Feedback Rating -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start-warning shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Average Rating
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                @if($averageRating > 0)
                                    {{ $averageRating }} <i class="fas fa-star text-warning fa-sm"></i>
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-warning bg-opacity-10">
                                <i class="fas fa-star fa-lg text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Events Table -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-list me-2 text-primary"></i>My Recent Events
                    </h5>
                    <a href="{{ route('organizer.events.index') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    @if($recentEvents->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Event Title</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Registered</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEvents as $event)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                                                @php
                                                    $icon = match($event->category->name ?? 'Event') {
                                                        'Webinar' => 'fa-video',
                                                        'Workshop' => 'fa-tools',
                                                        'Seminar' => 'fa-chalkboard-teacher',
                                                        'Sports' => 'fa-futbol',
                                                        'Cultural' => 'fa-music',
                                                        'Academic' => 'fa-book',
                                                        default => 'fa-calendar-alt'
                                                    };
                                                @endphp
                                                <i class="fas {{ $icon }} text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $event->title }}</h6>
                                                <small class="text-muted">{{ $event->category->name ?? 'Uncategorized' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="d-block">{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</span>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</small>
                                    </td>
                                    <td>
                                        @switch($event->status)
                                            @case('upcoming')
                                                <span class="badge bg-success">Upcoming</span>
                                                @break
                                            @case('ongoing')
                                                <span class="badge bg-primary">Ongoing</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-secondary">Completed</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                                @break
                                            @default
                                                <span class="badge bg-info">{{ ucfirst($event->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-users me-1"></i>{{ $event->registrations_count }}/{{ $event->capacity }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('organizer.events.edit', $event->id) }}" 
                                           class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('organizer.events.registrations', $event->id) }}" 
                                           class="btn btn-sm btn-outline-success" title="View Registrations">
                                            <i class="fas fa-users"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No Events Yet</h6>
                        <p class="text-muted small mb-3">You haven't created any events yet. Start by creating your first event!</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4 mb-4">
            <!-- Create Event Button -->
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <h5 class="mb-3">Ready to organize?</h5>
                    <p class="text-muted mb-3">Create a new event and start accepting registrations!</p>
                    <a href="{{ route('organizer.events.create') }}" class="btn btn-success btn-lg w-100">
                        <i class="fas fa-plus-circle me-2"></i>Create New Event
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2 text-info"></i>Event Breakdown
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Upcoming Events</span>
                        <strong class="text-success">{{ $upcomingEvents }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Completed Events</span>
                        <strong class="text-secondary">{{ $completedEvents }}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Events</span>
                        <strong>{{ $totalEvents }}</strong>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('organizer.events.create') }}" class="btn btn-outline-success">
                            <i class="fas fa-plus me-2"></i>Create Event
                        </a>
                        <a href="{{ route('organizer.events.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-alt me-2"></i>Manage Events
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .border-start-primary {
        border-left: 4px solid #4e73df !important;
    }

    .border-start-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-start-warning {
        border-left: 4px solid #f6c23e !important;
    }
</style>
@endpush
