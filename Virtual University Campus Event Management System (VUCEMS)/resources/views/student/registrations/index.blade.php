@extends('layouts.app')

@section('title', 'My Registrations - VUCEMS')
@section('page-title', 'My Registrations')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">My Event Registrations</h4>
                    <p class="text-muted mb-0">View and manage your event registrations</p>
                </div>
                <a href="{{ route('events.index') }}" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i>Browse Events
                </a>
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
    <!-- Registrations Table -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-ticket-alt me-2 text-primary"></i>
                Registered Events ({{ $registrations->total() }})
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Registered On</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $registration)
                        @php
                            $isPast = $registration->event->date < now()->format('Y-m-d');
                            $isUpcoming = !$isPast;
                        @endphp
                        <tr class="{{ $isPast ? 'table-light' : '' }}">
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
                                            {{ $registration->event->category->name ?? 'Uncategorized' }}
                                            • by {{ $registration->event->organizer->name ?? 'Unknown' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <i class="fas fa-calendar me-1 text-primary"></i>
                                    {{ \Carbon\Carbon::parse($registration->event->date)->format('M d, Y') }}
                                </div>
                                <div>
                                    <i class="fas fa-clock me-1 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($registration->event->time)->format('g:i A') }}
                                </div>
                            </td>
                            <td>
                                <span class="text-truncate d-block" style="max-width: 150px;" title="{{ $registration->event->location }}">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                    {{ $registration->event->location }}
                                </span>
                            </td>
                            <td>
                                @if($isPast)
                                    <span class="badge bg-secondary">Completed</span>
                                @else
                                    <span class="badge bg-success">Upcoming</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $registration->created_at->format('M d, Y') }}</small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('events.show', $registration->event->id) }}" 
                                   class="btn btn-sm btn-outline-primary me-1" 
                                   title="View Event">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($isUpcoming)
                                <form action="{{ route('student.registrations.destroy', $registration->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to cancel your registration for this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Registration">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                @else
                                @php
                                    $hasFeedback = \App\Models\Feedback::where('user_id', auth()->id())
                                        ->where('event_id', $registration->event->id)
                                        ->exists();
                                @endphp
                                @if(!$hasFeedback)
                                <a href="{{ route('student.feedback.create', $registration->event->id) }}" 
                                   class="btn btn-sm btn-outline-success" 
                                   title="Give Feedback">
                                    <i class="fas fa-star"></i>
                                </a>
                                @else
                                <span class="badge bg-info">Feedback Given</span>
                                @endif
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
    <!-- No Registrations -->
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-ticket-alt fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Registrations Yet</h5>
            <p class="text-muted mb-4">
                You haven't registered for any events yet. Browse upcoming events and register to participate!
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
    .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.05);
    }
</style>
@endpush
