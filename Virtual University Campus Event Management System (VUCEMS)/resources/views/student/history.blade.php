@extends('layouts.app')

@section('title', 'Registration History - VUCEMS')
@section('page-title', 'Registration History')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Registration History</h4>
                    <p class="text-muted mb-0">View all your event registrations and their status</p>
                </div>
                <div>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                    </a>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Browse Events
                    </a>
                </div>
            </div>
        </div>
    </div>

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

    @if($registrations->count() > 0)
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-start-success shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Active Registrations</small>
                            <h4 class="mb-0 text-success">
                                {{ $registrations->where('status', 'registered')->count() }}
                            </h4>
                        </div>
                        <div class="icon-circle bg-success bg-opacity-10">
                            <i class="fas fa-check text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start-danger shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Cancelled</small>
                            <h4 class="mb-0 text-danger">
                                {{ $registrations->where('status', 'cancelled')->count() }}
                            </h4>
                        </div>
                        <div class="icon-circle bg-danger bg-opacity-10">
                            <i class="fas fa-times text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start-info shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Registrations</small>
                            <h4 class="mb-0 text-info">
                                {{ $registrations->total() }}
                            </h4>
                        </div>
                        <div class="icon-circle bg-info bg-opacity-10">
                            <i class="fas fa-history text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-list-alt me-2 text-primary"></i>
                All Registrations
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Event Name</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Registered On</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $registration)
                        @php
                            $isPast = $registration->event->date < now()->format('Y-m-d');
                            $isCompleted = $isPast && $registration->status === 'registered';
                            $hasFeedback = in_array($registration->event->id, $feedbackGiven);
                        @endphp
                        <tr class="{{ $registration->status === 'cancelled' ? 'table-light' : '' }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                                        @php
                                            $icon = match($registration->event->category->name ?? 'Event') {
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
                                        <h6 class="mb-0 fw-semibold">
                                            {{ $registration->event->title }}
                                        </h6>
                                        <small class="text-muted">
                                            by {{ $registration->event->organizer->name ?? 'Unknown' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ $registration->event->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <i class="fas fa-calendar me-1 text-primary"></i>
                                    {{ \Carbon\Carbon::parse($registration->event->date)->format('M d, Y') }}
                                </div>
                                @if($isPast)
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>Past event
                                </small>
                                @endif
                            </td>
                            <td>
                                @if($registration->status === 'registered')
                                    @if($isCompleted)
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-check-circle me-1"></i>Attended
                                    </span>
                                    @else
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Registered
                                    </span>
                                    @endif
                                @else
                                <span class="badge bg-danger">
                                    <i class="fas fa-times me-1"></i>Cancelled
                                </span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $registration->created_at->format('M d, Y') }}</small>
                                <br>
                                <small class="text-muted">{{ $registration->created_at->diffForHumans() }}</small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('events.show', $registration->event->id) }}" 
                                   class="btn btn-sm btn-outline-primary me-1" 
                                   title="View Event">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                @if($isCompleted && !$hasFeedback)
                                <!-- Give Feedback Button -->
                                <a href="{{ route('student.feedback.create', $registration->event->id) }}" 
                                   class="btn btn-sm btn-outline-success" 
                                   title="Give Feedback">
                                    <i class="fas fa-star"></i>
                                </a>
                                @elseif($isCompleted && $hasFeedback)
                                <!-- Feedback Given Badge -->
                                <span class="badge bg-info">
                                    <i class="fas fa-comment me-1"></i>Feedback Given
                                </span>
                                @elseif($registration->status === 'registered' && !$isPast)
                                <!-- Cancel Button -->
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
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if($registrations->hasPages())
        <div class="card-footer bg-white">
            {{ $registrations->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
    @else
    <!-- No History -->
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-history fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Registration History</h5>
            <p class="text-muted mb-4">
                You haven't registered for any events yet. Start exploring events and register to participate!
            </p>
            <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-search me-2"></i>Browse Events
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .border-start-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-start-danger {
        border-left: 4px solid #e74a3b !important;
    }

    .border-start-info {
        border-left: 4px solid #36b9cc !important;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.05);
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
    var button = event.relatedTarget;
    var registrationId = button.getAttribute('data-registration-id');
    var eventTitle = button.getAttribute('data-event-title');
    var eventDate = button.getAttribute('data-event-date');
    
    document.getElementById('modal-event-title').textContent = eventTitle;
    document.getElementById('modal-event-date').textContent = eventDate;
    document.getElementById('cancel-form').action = '/student/registrations/' + registrationId + '/cancel';
});
</script>
@endpush