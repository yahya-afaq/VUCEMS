@extends('layouts.app')

@section('title', 'VUCEMS - Virtual University Campus Event Management System')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5 mb-0" style="margin-top: -1.5rem;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    Discover & Join<br>
                    <span class="text-warning">University Events</span>
                </h1>
                <p class="lead mb-4">
                    Your gateway to campus events, workshops, seminars, and more. 
                    Connect with organizers and never miss an opportunity to learn and grow.
                </p>
                <div class="d-flex gap-3">
                    <a href="{{ route('events.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-calendar-alt me-2"></i>Browse Events
                    </a>
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Get Started
                    </a>
                    @endguest
                    @auth
                    @if(auth()->user()->isStudent())
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-tachometer-alt me-2"></i>My Dashboard
                    </a>
                    @endif
                    @endauth
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center">
                <i class="fas fa-graduation-cap fa-10x opacity-25"></i>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="stats-section bg-white py-4 shadow-sm">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3 mb-md-0">
                <div class="stat-item">
                    <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                    <h3 class="fw-bold mb-0">{{ $stats['total_events'] }}</h3>
                    <small class="text-muted">Total Events</small>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3 mb-md-0">
                <div class="stat-item">
                    <i class="fas fa-user-graduate fa-2x text-success mb-2"></i>
                    <h3 class="fw-bold mb-0">{{ $stats['total_students'] }}</h3>
                    <small class="text-muted">Students</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <i class="fas fa-user-tie fa-2x text-info mb-2"></i>
                    <h3 class="fw-bold mb-0">{{ $stats['total_organizers'] }}</h3>
                    <small class="text-muted">Organizers</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                    <h3 class="fw-bold mb-0">{{ $stats['upcoming_events'] }}</h3>
                    <small class="text-muted">Upcoming</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events Section -->
<section class="featured-events py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">
                <i class="fas fa-star text-warning me-2"></i>Featured Events
            </h2>
            <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                View All <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        @if($featuredEvents->count() > 0)
        <div class="row g-4">
            @foreach($featuredEvents as $event)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm event-card">
                    <!-- Event Image Placeholder -->
                    <div class="card-img-top bg-gradient" style="height: 150px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="fas {{ $event->category->name === 'Webinar' ? 'fa-video' : ($event->category->name === 'Workshop' ? 'fa-tools' : ($event->category->name === 'Seminar' ? 'fa-chalkboard-teacher' : ($event->category->name === 'Sports' ? 'fa-futbol' : ($event->category->name === 'Cultural' ? 'fa-music' : 'fa-book')))) }} fa-3x text-white opacity-50"></i>
                        </div>
                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">{{ $event->category->name }}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ Str::limit($event->title, 40) }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($event->description, 80) }}</p>
                        <div class="d-flex align-items-center mb-2 small text-muted">
                            <i class="fas fa-calendar me-2"></i>
                            {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                        </div>
                        <div class="d-flex align-items-center mb-2 small text-muted">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            {{ Str::limit($event->location, 30) }}
                        </div>
                        <div class="d-flex align-items-center small text-muted">
                            <i class="fas fa-users me-2"></i>
                            {{ $event->registrations()->count() }} / {{ $event->capacity }} registered
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary w-100">
                            <i class="fas fa-eye me-1"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5 bg-light rounded">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Upcoming Events</h5>
            <p class="text-muted mb-0">Check back soon for new events!</p>
        </div>
        @endif
    </div>
</section>

<!-- Browse by Category Section -->
<section class="categories-section py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-tags text-primary me-2"></i>Browse by Category
        </h2>

        @if($categories->count() > 0)
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-md-4 col-lg-2">
                <a href="{{ route('events.index', ['category' => $category->id]) }}" class="text-decoration-none">
                    <div class="card h-100 text-center category-card hover-shadow">
                        <div class="card-body py-4">
                            <div class="category-icon mb-3">
                                <i class="fas {{ $category->name === 'Webinar' ? 'fa-video' : ($category->name === 'Workshop' ? 'fa-tools' : ($category->name === 'Seminar' ? 'fa-chalkboard-teacher' : ($category->name === 'Sports' ? 'fa-futbol' : ($category->name === 'Cultural' ? 'fa-music' : 'fa-book')))) }} fa-2x text-primary"></i>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $category->name }}</h6>
                            <small class="text-muted">{{ $category->events_count }} event{{ $category->events_count !== 1 ? 's' : '' }}</small>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-4">
            <p class="text-muted mb-0">No categories available.</p>
        </div>
        @endif
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Ready to Get Started?</h2>
        <p class="lead mb-4">Join thousands of students and organizers on VUCEMS</p>
        @guest
        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
            <i class="fas fa-user-plus me-2"></i>Create Free Account
        </a>
        @endguest
        @auth
        <a href="{{ route('events.index') }}" class="btn btn-light btn-lg">
            <i class="fas fa-calendar-alt me-2"></i>Explore Events
        </a>
        @endauth
    </div>
</section>
@endsection

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    
    .min-vh-50 {
        min-height: 50vh;
    }
    
    .stat-item {
        padding: 1rem;
    }
    
    .event-card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
    }
    
    .category-card:hover {
        transform: translateY(-3px);
        transition: all 0.3s ease;
        border-color: var(--primary-color);
    }
    
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endpush
