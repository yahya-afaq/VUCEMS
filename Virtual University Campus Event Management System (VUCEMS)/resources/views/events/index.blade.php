@extends('layouts.app')

@section('title', 'Browse Events - VUCEMS')
@section('page-title', 'Browse Events')

@section('content')
<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-lg-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2 text-primary"></i>Filters
                </h5>
            </div>
            <div class="card-body">
                <!-- Search -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Search</label>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="search-input" 
                               placeholder="Search events..."
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="button" id="clear-search">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select id="category-filter" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Date Range Filter -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Date Range</label>
                    <div class="mb-2">
                        <input type="date" 
                               class="form-control" 
                               id="date-from" 
                               placeholder="From date"
                               value="{{ request('date_from') }}">
                    </div>
                    <div>
                        <input type="date" 
                               class="form-control" 
                               id="date-to" 
                               placeholder="To date"
                               value="{{ request('date_to') }}">
                    </div>
                </div>

                <!-- Clear Filters -->
                <button type="button" id="clear-filters" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="fas fa-times me-1"></i>Clear All Filters
                </button>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card shadow-sm mt-3">
            <div class="card-body text-center">
                <h6 class="text-muted mb-2">Upcoming Events</h6>
                <h3 class="text-primary mb-0" id="events-count">{{ $events->total() }}</h3>
            </div>
        </div>
    </div>

    <!-- Events Grid -->
    <div class="col-lg-9">
        <!-- Results Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0" id="results-title">All Upcoming Events</h4>
            <span class="text-muted" id="results-count">
                {{ $events->total() }} event{{ $events->total() !== 1 ? 's' : '' }} found
            </span>
        </div>

        <!-- Loading Indicator -->
        <div id="loading-indicator" class="text-center py-5 d-none">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-2">Searching events...</p>
        </div>

        <!-- Events Cards Container -->
        <div id="events-container">
            @if($events->count() > 0)
            <!-- Events Cards -->
            <div class="row g-4" id="events-grid">
                @foreach($events as $event)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm event-card">
                        <!-- Event Banner -->
                        <div class="card-img-top position-relative" style="height: 160px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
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
                                <i class="fas {{ $icon }} fa-3x text-white opacity-50"></i>
                            </div>
                            <!-- Category Badge -->
                            <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                {{ $event->category->name ?? 'Uncategorized' }}
                            </span>
                            <!-- Status Badge -->
                            @if($event->status === 'upcoming')
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Upcoming</span>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-truncate" title="{{ $event->title }}">
                                {{ $event->title }}
                            </h5>
                            <p class="card-text text-muted small">
                                {{ Str::limit($event->description, 80) }}
                            </p>

                            <!-- Event Details -->
                            <div class="mb-2">
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-calendar me-2 text-primary"></i>
                                    {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                                </small>
                            </div>
                            <div class="mb-2">
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-clock me-2 text-primary"></i>
                                    {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                                </small>
                            </div>
                            <div class="mb-2">
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                    <span class="text-truncate" style="max-width: 200px;">{{ $event->location }}</span>
                                </small>
                            </div>
                            <div>
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-user-tie me-2 text-primary"></i>
                                    {{ $event->organizer->name ?? 'Unknown' }}
                                </small>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="card-footer bg-white border-top-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $event->registrations()->where('status', 'registered')->count() }}/{{ $event->capacity }}
                                </small>
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4" id="pagination-container">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
            @else
            <!-- No Events Found -->
            <div class="text-center py-5 bg-light rounded" id="no-events">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No Events Found</h5>
                <p class="text-muted mb-3">
                    No upcoming events at the moment. Check back soon!
                </p>
                <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-redo me-1"></i>Reset Filters
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .event-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .card-img-top {
        overflow: hidden;
    }
    
    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // CSRF Token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Debounce function to limit API calls
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Search events via AJAX
    function searchEvents() {
        const search = $('#search-input').val();
        const category = $('#category-filter').val();
        const dateFrom = $('#date-from').val();
        const dateTo = $('#date-to').val();

        // Show loading indicator
        $('#loading-indicator').removeClass('d-none');
        $('#events-container').addClass('d-none');

        // Make AJAX request
        $.ajax({
            url: '{{ route("events.search") }}',
            method: 'GET',
            data: {
                search: search,
                category: category,
                date_from: dateFrom,
                date_to: dateTo
            },
            success: function(response) {
                if (response.success) {
                    // Update count
                    $('#events-count').text(response.count);
                    $('#results-count').text(response.count + ' event' + (response.count !== 1 ? 's' : '') + ' found');

                    // Update title
                    let title = 'All Upcoming Events';
                    if (search) {
                        title = 'Search results for "' + search + '"';
                    } else if (category) {
                        const categoryName = $('#category-filter option:selected').text();
                        title = categoryName + ' Events';
                    }
                    $('#results-title').text(title);

                    // Render events
                    renderEvents(response.events);
                }
            },
            error: function(xhr) {
                console.error('Search error:', xhr.responseText);
                showNoEvents('An error occurred while searching. Please try again.');
            },
            complete: function() {
                $('#loading-indicator').addClass('d-none');
                $('#events-container').removeClass('d-none');
            }
        });
    }

    // Render event cards
    function renderEvents(events) {
        if (events.length === 0) {
            showNoEvents('No events found matching your criteria. Try adjusting your filters.');
            return;
        }

        // Category icons mapping
        const categoryIcons = {
            'Webinar': 'fa-video',
            'Workshop': 'fa-tools',
            'Seminar': 'fa-chalkboard-teacher',
            'Sports': 'fa-futbol',
            'Cultural': 'fa-music',
            'Academic': 'fa-book'
        };

        let html = '<div class="row g-4">';
        
        events.forEach(function(event) {
            const icon = categoryIcons[event.category?.name] || 'fa-calendar-alt';
            const categoryName = event.category?.name || 'Uncategorized';
            
            html += `
                <div class="col-md-4 fade-in">
                    <div class="card h-100 shadow-sm event-card">
                        <!-- Event Banner -->
                        <div class="card-img-top position-relative" style="height: 160px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <i class="fas ${icon} fa-3x text-white opacity-50"></i>
                            </div>
                            <!-- Category Badge -->
                            <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                ${categoryName}
                            </span>
                            <!-- Status Badge -->
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Upcoming</span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-truncate" title="${event.title}">
                                ${event.title}
                            </h5>
                            <p class="card-text text-muted small">
                                ${event.description}
                            </p>

                            <!-- Event Details -->
                            <div class="mb-2">
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-calendar me-2 text-primary"></i>
                                    ${event.date}
                                </small>
                            </div>
                            <div class="mb-2">
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-clock me-2 text-primary"></i>
                                    ${event.time}
                                </small>
                            </div>
                            <div class="mb-2">
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                    <span class="text-truncate" style="max-width: 200px;">${event.location}</span>
                                </small>
                            </div>
                            <div>
                                <small class="d-flex align-items-center text-muted">
                                    <i class="fas fa-user-tie me-2 text-primary"></i>
                                    ${event.organizer}
                                </small>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="card-footer bg-white border-top-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-users me-1"></i>
                                    ${event.registered}/${event.capacity}
                                </small>
                                <a href="${event.url}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        
        // Hide pagination for AJAX results (show all matching events)
        $('#pagination-container').hide();
        $('#events-container').html(html);
    }

    // Show no events message
    function showNoEvents(message) {
        const html = `
            <div class="text-center py-5 bg-light rounded fade-in">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No Events Found</h5>
                <p class="text-muted mb-3">${message}</p>
                <button type="button" id="reset-filters-btn" class="btn btn-outline-primary">
                    <i class="fas fa-redo me-1"></i>Reset Filters
                </button>
            </div>
        `;
        $('#events-container').html(html);
        $('#events-count').text('0');
    }

    // Debounced search function (300ms delay)
    const debouncedSearch = debounce(searchEvents, 300);

    // Event listeners
    $('#search-input').on('input', debouncedSearch);
    $('#category-filter').on('change', searchEvents);
    $('#date-from, #date-to').on('change', searchEvents);

    // Clear search button
    $('#clear-search').on('click', function() {
        $('#search-input').val('');
        searchEvents();
    });

    // Clear all filters button
    $('#clear-filters').on('click', function() {
        $('#search-input').val('');
        $('#category-filter').val('');
        $('#date-from').val('');
        $('#date-to').val('');
        searchEvents();
    });

    // Reset filters button (in no events message)
    $(document).on('click', '#reset-filters-btn', function() {
        $('#search-input').val('');
        $('#category-filter').val('');
        $('#date-from').val('');
        $('#date-to').val('');
        searchEvents();
    });
});
</script>
@endpush
