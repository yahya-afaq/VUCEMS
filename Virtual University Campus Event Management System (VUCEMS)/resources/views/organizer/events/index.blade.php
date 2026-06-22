@extends('layouts.app')

@section('title', 'My Events - VUCEMS')
@section('page-title', 'My Events')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">My Events</h4>
            <p class="text-muted mb-0">Manage all your created events</p>
        </div>
        <a href="{{ route('organizer.events.create') }}" class="btn btn-success">
            <i class="fas fa-plus-circle me-1"></i>Create New Event
        </a>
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

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('organizer.events.index') }}" class="row g-3">
                <!-- Search -->
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" 
                               class="form-control" 
                               name="search" 
                               placeholder="Search by title..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">All Statuses</option>
                        <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Filter Buttons -->
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('organizer.events.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Table -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-2 text-primary"></i>
                Events ({{ $events->total() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @if($events->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Event</th>
                            <th>Category</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th class="text-center">Registrations</th>
                            <th>Status</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $index => $event)
                        <tr>
                            <td>{{ $events->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($event->banner_image)
                                    <img src="{{ asset('storage/' . $event->banner_image) }}" 
                                         alt="{{ $event->title }}" 
                                         class="rounded me-2" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                    <div class="bg-secondary rounded me-2 d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-calendar text-white"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('events.show', $event->id) }}" 
                                           class="text-decoration-none fw-semibold">
                                            {{ Str::limit($event->title, 30) }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ $event->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <i class="fas fa-calendar-day text-muted me-1"></i>
                                    {{ $event->date->format('M d, Y') }}
                                </div>
                                <div>
                                    <i class="fas fa-clock text-muted me-1"></i>
                                    {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                {{ Str::limit($event->location, 20) }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">
                                    {{ $event->registrations_count }} / {{ $event->capacity }}
                                </span>
                            </td>
                            <td>
                                @switch($event->status)
                                    @case('upcoming')
                                        <span class="badge bg-primary">Upcoming</span>
                                        @break
                                    @case('ongoing')
                                        <span class="badge bg-success">Ongoing</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-secondary">Completed</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ ucfirst($event->status) }}</span>
                                @endswitch
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- View Registrations -->
                                    <a href="{{ route('organizer.events.registrations', $event->id) }}" 
                                       class="btn btn-outline-info"
                                       title="View Registrations">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <!-- Edit -->
                                    <a href="{{ route('organizer.events.edit', $event->id) }}" 
                                       class="btn btn-outline-secondary"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <!-- Delete -->
                                    <button type="button" 
                                            class="btn btn-outline-danger"
                                            title="Cancel Event"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-event-id="{{ $event->id }}"
                                            data-event-title="{{ $event->title }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white">
                {{ $events->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No Events Found</h5>
                <p class="text-muted">You haven't created any events yet.</p>
                <a href="{{ route('organizer.events.create') }}" class="btn btn-success">
                    <i class="fas fa-plus-circle me-1"></i>Create Your First Event
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Cancel Event
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to cancel this event?</p>
                <p class="fw-semibold text-danger mt-2 mb-0" id="eventTitle"></p>
                <p class="text-muted small mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    This action cannot be undone. All registrations for this event will also be deleted.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Yes, Cancel Event
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Delete Modal - Set event data
document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const eventId = button.getAttribute('data-event-id');
    const eventTitle = button.getAttribute('data-event-title');
    
    // Update modal content
    document.getElementById('eventTitle').textContent = eventTitle;
    
    // Update form action
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/organizer/events/${eventId}`;
});
</script>
@endpush
