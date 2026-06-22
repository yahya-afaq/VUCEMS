@extends('layouts.app')

@section('title', 'Manage Events - VUCEMS')
@section('page-title', 'Manage All Events')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Manage Events</h4>
            <p class="text-muted mb-0">Full control over all events in the system</p>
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

    <!-- Status Update Toast -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="statusToast" class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>
                    <span id="toastMessage">Status updated successfully!</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.events.index') }}" class="row g-3">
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

                <!-- Category Filter -->
                <div class="col-md-3">
                    <select class="form-select" name="category">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Buttons -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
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
                            <th>Organizer</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th style="width: 100px;">Actions</th>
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
                                        <div class="small text-muted">
                                            <i class="fas fa-users me-1"></i>{{ $event->registrations_count }} / {{ $event->capacity }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle-sm me-2">
                                        {{ strtoupper(substr($event->organizer->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $event->organizer->name ?? 'Unknown' }}</div>
                                        <small class="text-muted">{{ $event->organizer->email ?? '' }}</small>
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
                                <div class="small text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                                </div>
                            </td>
                            <td>
                                <!-- Status Dropdown (AJAX) -->
                                <select class="form-select form-select-sm status-dropdown" 
                                        data-event-id="{{ $event->id }}"
                                        onchange="updateStatus(this)">
                                    <option value="upcoming" {{ $event->status === 'upcoming' ? 'selected' : '' }}>
                                        Upcoming
                                    </option>
                                    <option value="ongoing" {{ $event->status === 'ongoing' ? 'selected' : '' }}>
                                        Ongoing
                                    </option>
                                    <option value="completed" {{ $event->status === 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>
                                    <option value="cancelled" {{ $event->status === 'cancelled' ? 'selected' : '' }}>
                                        Cancelled
                                    </option>
                                </select>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- View -->
                                    <a href="{{ route('events.show', $event->id) }}" 
                                       class="btn btn-outline-primary"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <!-- Delete -->
                                    <button type="button" 
                                            class="btn btn-outline-danger"
                                            title="Delete"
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
                <p class="text-muted">No events match your search criteria.</p>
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
                    <i class="fas fa-exclamation-triangle me-2"></i>Delete Event
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete this event?</p>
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
                        <i class="fas fa-trash me-1"></i>Yes, Delete Event
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle-sm {
    width: 32px;
    height: 32px;
    background-color: #6c757d;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
}

.status-dropdown {
    min-width: 120px;
}
</style>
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
    deleteForm.action = `/admin/events/${eventId}`;
});

// AJAX Status Update
function updateStatus(selectElement) {
    const eventId = selectElement.getAttribute('data-event-id');
    const status = selectElement.value;
    
    fetch(`/admin/events/${eventId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
        } else {
            showToast('Failed to update status', 'danger');
        }
    })
    .catch(error => {
        showToast('An error occurred', 'danger');
        console.error('Error:', error);
    });
}

function showToast(message, type) {
    const toast = document.getElementById('statusToast');
    const toastMessage = document.getElementById('toastMessage');
    
    toast.classList.remove('text-bg-success', 'text-bg-danger');
    toast.classList.add(type === 'success' ? 'text-bg-success' : 'text-bg-danger');
    
    toastMessage.textContent = message;
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}
</script>
@endpush
