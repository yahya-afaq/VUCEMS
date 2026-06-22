@extends('layouts.app')

@section('title', 'Event Registrations - VUCEMS')
@section('page-title', 'Event Registrations')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Event Registrations</h4>
            <p class="text-muted mb-0">View and manage registrations for your event</p>
        </div>
        <div>
            <a href="{{ route('organizer.events.registrations.export', $event->id) }}" class="btn btn-success me-2">
                <i class="fas fa-file-csv me-1"></i>Export to CSV
            </a>
            <a href="{{ route('organizer.events.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to My Events
            </a>
        </div>
    </div>

    <!-- Event Details Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-2 text-primary"></i>Event Details
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="fw-semibold">{{ $event->title }}</h5>
                    <div class="row mt-3">
                        <div class="col-sm-6 mb-2">
                            <i class="fas fa-tag text-muted me-2"></i>
                            <strong>Category:</strong> {{ $event->category->name ?? 'N/A' }}
                        </div>
                        <div class="col-sm-6 mb-2">
                            <i class="fas fa-calendar-day text-muted me-2"></i>
                            <strong>Date:</strong> {{ $event->date->format('M d, Y') }}
                        </div>
                        <div class="col-sm-6 mb-2">
                            <i class="fas fa-clock text-muted me-2"></i>
                            <strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                        </div>
                        <div class="col-sm-6 mb-2">
                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                            <strong>Location:</strong> {{ $event->location }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="border rounded p-3 bg-light">
                        <h2 class="text-primary mb-0">{{ $totalRegistered }}</h2>
                        <small class="text-muted">Registered / {{ $event->capacity }} Capacity</small>
                        <div class="progress mt-2" style="height: 10px;">
                            <?php $percentage = ($event->capacity > 0) ? ($totalRegistered / $event->capacity) * 100 : 0; ?>
                            <div class="progress-bar bg-primary" role="progressbar" 
                                 style="width: {{ min($percentage, 100) }}%" 
                                 aria-valuenow="{{ $totalRegistered }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="{{ $event->capacity }}">
                            </div>
                        </div>
                    </div>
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

    <!-- Search Bar -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" 
                               class="form-control" 
                               id="searchInput" 
                               placeholder="Search by student name or email..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <span class="text-muted">
                        Showing <span id="resultCount">{{ $registrations->total() }}</span> registration(s)
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Registrations Table -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-users me-2 text-primary"></i>
                Registered Students
            </h5>
        </div>
        <div class="card-body p-0">
            <div id="registrationsTable">
                @if($registrations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="registrationsBody">
                            @foreach($registrations as $index => $registration)
                            <tr>
                                <td>{{ $registrations->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2">
                                            {{ strtoupper(substr($registration->user->name, 0, 1)) }}
                                        </div>
                                        {{ $registration->user->name }}
                                    </div>
                                </td>
                                <td>
                                    <a href="mailto:{{ $registration->user->email }}" class="text-decoration-none">
                                        {{ $registration->user->email }}
                                    </a>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($registration->created_at)->format('M d, Y - g:i A') }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>{{ ucfirst($registration->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white">
                    {{ $registrations->links() }}
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No Registrations Found</h5>
                    <p class="text-muted">No students have registered for this event yet.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 36px;
    height: 36px;
    background-color: #6c757d;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>
@endsection

@push('scripts')
<script>
// AJAX Search functionality
let searchTimeout;

document.getElementById('searchInput').addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const searchTerm = e.target.value;
    
    searchTimeout = setTimeout(function() {
        if (searchTerm.length >= 2 || searchTerm.length === 0) {
            fetchRegistrations(searchTerm);
        }
    }, 300);
});

function fetchRegistrations(search) {
    const url = '{{ route('organizer.events.registrations.search', $event->id) }}?search=' + encodeURIComponent(search);
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateTable(data.registrations);
                document.getElementById('resultCount').textContent = data.count;
            }
        })
        .catch(error => console.error('Error:', error));
}

function updateTable(registrations) {
    const tbody = document.getElementById('registrationsBody');
    
    if (registrations.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-4">
                    <i class="fas fa-search fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No matching registrations found</p>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    registrations.forEach((reg, index) => {
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar-circle me-2">
                            ${reg.student_name.charAt(0).toUpperCase()}
                        </div>
                        ${reg.student_name}
                    </div>
                </td>
                <td>
                    <a href="mailto:${reg.student_email}" class="text-decoration-none">
                        ${reg.student_email}
                    </a>
                </td>
                <td>${reg.registered_at}</td>
                <td>
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle me-1"></i>${reg.status}
                    </span>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}
</script>
@endpush
