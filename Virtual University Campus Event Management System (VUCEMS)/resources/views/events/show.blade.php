@extends('layouts.app')

@section('title', $event->title . ' - VUCEMS')
@section('page-title', $event->title)

@section('content')
<div class="row">
    <!-- Event Details -->
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <!-- Event Banner -->
            <div class="card-img-top position-relative" style="height: 250px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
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
                    <i class="fas {{ $icon }} fa-5x text-white opacity-50"></i>
                </div>
                <!-- Category Badge -->
                <span class="badge bg-warning position-absolute top-0 end-0 m-3 fs-6">
                    {{ $event->category->name ?? 'Uncategorized' }}
                </span>
            </div>

            <div class="card-body">
                <h2 class="card-title fw-bold mb-3">{{ $event->title }}</h2>

                <!-- Event Meta -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="fas fa-calendar fa-lg text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Date</small>
                                <strong>{{ \Carbon\Carbon::parse($event->date)->format('l, F d, Y') }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="fas fa-clock fa-lg text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Time</small>
                                <strong>{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="fas fa-map-marker-alt fa-lg text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Location</small>
                                <strong>{{ $event->location }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="fas fa-user-tie fa-lg text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Organizer</small>
                                <strong>{{ $event->organizer->name ?? 'Unknown' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Online Link -->
                @if($event->online_link)
                <div class="alert alert-info mb-4">
                    <i class="fas fa-video me-2"></i>
                    <strong>Online Event:</strong>
                    <a href="{{ $event->online_link }}" target="_blank" class="alert-link">
                        {{ $event->online_link }}
                    </a>
                </div>
                @endif

                <!-- Description -->
                <h5 class="fw-bold mb-3">About This Event</h5>
                <p class="card-text text-muted" style="white-space: pre-line;">{{ $event->description }}</p>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Registration Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-ticket-alt me-2 text-primary"></i>Registration
                </h5>
            </div>
            <div class="card-body">
                <!-- Capacity Progress -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Capacity</small>
                        <small class="text-muted">{{ $registrationCount }} / {{ $event->capacity }}</small>
                    </div>
                    <div class="progress" style="height: 10px;">
                        @php $percentage = ($registrationCount / $event->capacity) * 100; @endphp
                        <div class="progress-bar {{ $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success') }}" 
                             style="width: {{ min($percentage, 100) }}%"></div>
                    </div>
                </div>

                @auth
                    @if($isRegistered)
                    <div class="alert alert-success mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        You are registered for this event!
                    </div>
                    <a href="{{ route('student.registrations.index') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-ticket-alt me-1"></i>View My Registrations
                    </a>
                    @elseif($isFull)
                    <div class="alert alert-danger mb-3">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        This event is full!
                    </div>
                    @else
                    <form action="{{ route('student.registrations.store', $event->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Register Now
                        </button>
                    </form>
                    @endif
                @else
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Please login to register for this event.
                </div>
                <a href="{{ route('login') }}" class="btn btn-primary w-100">
                    <i class="fas fa-sign-in-alt me-1"></i>Login to Register
                </a>
                @endauth
            </div>
        </div>

        <!-- Event Stats Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>Event Stats
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Registered</span>
                    <strong>{{ $registrationCount }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Available Spots</span>
                    <strong>{{ max($event->capacity - $registrationCount, 0) }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Total Capacity</span>
                    <strong>{{ $event->capacity }}</strong>
                </div>
            </div>
        </div>

        <!-- Share Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-share-alt me-2 text-primary"></i>Share Event
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" 
                       target="_blank" 
                       class="btn btn-outline-primary flex-fill">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($event->title) }}" 
                       target="_blank" 
                       class="btn btn-outline-info flex-fill">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}&title={{ urlencode($event->title) }}" 
                       target="_blank" 
                       class="btn btn-outline-primary flex-fill">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <button onclick="navigator.clipboard.writeText('{{ url()->current() }}')" 
                            class="btn btn-outline-secondary flex-fill">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Back Button -->
<div class="mt-4">
    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Events
    </a>
</div>
@endsection
