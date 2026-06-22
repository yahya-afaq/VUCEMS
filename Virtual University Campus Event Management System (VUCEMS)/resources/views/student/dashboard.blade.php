@extends('layouts.app')

@section('title', 'Student Dashboard - VUCEMS')
@section('page-title', 'Student Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h4 class="mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0 opacity-75">Here's an overview of your event registrations and activities.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Registered Events -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start-primary shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Events Registered
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalRegistered }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary bg-opacity-10">
                                <i class="fas fa-calendar-check fa-lg text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start-success shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Upcoming Events
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $upcomingEvents }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success bg-opacity-10">
                                <i class="fas fa-calendar-alt fa-lg text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Past Events -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start-info shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Past Events
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $pastEvents }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-info bg-opacity-10">
                                <i class="fas fa-history fa-lg text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Upcoming Registered Events Table -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day me-2 text-primary"></i>My Upcoming Events
                    </h5>
                    <a href="{{ route('student.registrations.index') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    @if($upcomingRegistrations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Event Name</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Location</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingRegistrations as $registration)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                                                <i class="fas fa-calendar text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $registration->event->title }}</h6>
                                                <small class="text-muted">{{ $registration->event->category->name ?? 'Uncategorized' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="d-block">{{ \Carbon\Carbon::parse($registration->event->date)->format('M d, Y') }}</span>
                                    </td>
                                    <td>
                                        <span class="d-block">{{ \Carbon\Carbon::parse($registration->event->time)->format('g:i A') }}</span>
                                    </td>
                                    <td>
                                        <span class="d-block text-truncate" style="max-width: 150px;" title="{{ $registration->event->location }}">
                                            {{ $registration->event->location }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('events.show', $registration->event->id) }}" 
                                           class="btn btn-sm btn-outline-primary me-1" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Cancel Registration"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#cancelModal"
                                                data-registration-id="{{ $registration->id }}"
                                                data-event-title="{{ $registration->event->title }}"
                                                data-event-date="{{ \Carbon\Carbon::parse($registration->event->date)->format('M d, Y') }}">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No Upcoming Events</h6>
                        <p class="text-muted small mb-3">You haven't registered for any upcoming events yet.</p>
                        <a href="{{ route('events.index') }}" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Browse Events
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Browse Events
                        </a>
                        <a href="{{ route('student.registrations.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-ticket-alt me-2"></i>My Registrations
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2 text-info"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $recentRegistrations = $upcomingRegistrations->take(3);
                    @endphp
                    @if($recentRegistrations->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentRegistrations as $reg)
                        <div class="list-group-item px-0 border-start-0 border-end-0">
                            <div class="d-flex">
                                <div class="me-3">
                                    <div class="icon-circle bg-success bg-opacity-10">
                                        <i class="fas fa-check text-success"></i>
                                    </div>
                                </div>
                                <div>
                                    <span class="fw-semibold">Registered for</span>
                                    <a href="{{ route('events.show', $reg->event->id) }}" class="text-primary">
                                        {{ $reg->event->title }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $reg->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted text-center mb-0">No recent activity</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Events Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-star me-2 text-warning"></i>Recommended Events
                    </h5>
                    <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-primary">
                        View All Events
                    </a>
                </div>
                <div class="card-body">
                    @if($recommendedEvents->count() > 0)
                    <div class="row g-4">
                        @foreach($recommendedEvents as $event)
                        <div class="col-md-3">
                            <div class="card h-100 shadow-sm event-card">
                                <!-- Event Banner -->
                                <div class="card-img-top position-relative" style="height: 120px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                                    <div class="d-flex align-items-center justify-content-center h-100">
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
                                        <i class="fas {{ $icon }} fa-2x text-white opacity-50"></i>
                                    </div>
                                    <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                        {{ $event->category->name ?? 'Uncategorized' }}
                                    </span>
                                </div>

                                <div class="card-body">
                                    <h6 class="card-title fw-bold text-truncate" title="{{ $event->title }}">
                                        {{ $event->title }}
                                    </h6>
                                    <div class="mb-1">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1 text-primary"></i>
                                            {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                                        </small>
                                    </div>
                                    <div>
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                            <span class="text-truncate">{{ $event->location }}</span>
                                        </small>
                                    </div>
                                </div>

                                <div class="card-footer bg-white border-top-0">
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-lightbulb fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No Recommendations Yet</h6>
                        <p class="text-muted small mb-3">
                            Register for events to get personalized recommendations!
                        </p>
                        <a href="{{ route('events.index') }}" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Browse Events
                        </a>
                    </div>
                    @endif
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

    .border-start-info {
        border-left: 4px solid #36b9cc !important;
    }

    .event-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .event-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endpush

@push('scripts')
<!-- Cancel Registration Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="cancelModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Cancel Registration
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-calendar-times fa-4x text-danger opacity-50"></i>
                </div>
                <h5 class="text-center mb-3">Are you sure you want to cancel?</h5>
                <p class="text-muted text-center mb-0">
                    You are about to cancel your registration for:
                </p>
                <div class="bg-light rounded p-3 my-3">
                    <h6 class="mb-1 text-center" id="modal-event-title">Event Name</h6>
                    <p class="text-muted text-center mb-0 small">
                        <i class="fas fa-calendar me-1"></i><span id="modal-event-date">Event Date</span>
                    </p>
                </div>
                <p class="text-muted small text-center mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    This action cannot be undone. You will need to register again if you change your mind.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>No, Keep It
                </button>
                <form id="cancel-form" action="" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-check me-1"></i>Yes, Cancel Registration
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Handle modal show event to populate data
document.getElementById('cancelModal').addEventListener('show.bs.modal', function (event) {
    // Button that triggered the modal
    var button = event.relatedTarget;
    
    // Extract info from data-bs-* attributes
    var registrationId = button.getAttribute('data-registration-id');
    var eventTitle = button.getAttribute('data-event-title');
    var eventDate = button.getAttribute('data-event-date');
    
    // Update the modal's content
    document.getElementById('modal-event-title').textContent = eventTitle;
    document.getElementById('modal-event-date').textContent = eventDate;
    
    // Update form action
    document.getElementById('cancel-form').action = '/student/registrations/' + registrationId + '/cancel';
});
</script>
@endpush
