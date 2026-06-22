@extends('layouts.app')

@section('title', 'My Notifications - VUCEMS')
@section('page-title', 'My Notifications')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Notifications</h4>
                    <p class="text-muted mb-0">Stay updated with your event activities</p>
                </div>
                <div>
                    @if($notifications->where('is_read', false)->count() > 0)
                    <form action="{{ route('student.notifications.read-all') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-check-double me-1"></i>Mark All as Read
                        </button>
                    </form>
                    @endif
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary ms-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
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

    @if($notifications->count() > 0)
    <!-- Notifications List -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-bell me-2 text-primary"></i>
                    All Notifications ({{ $notifications->total() }})
                </h5>
                <span class="badge bg-danger" id="unread-badge">
                    {{ $notifications->where('is_read', false)->count() }} unread
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @foreach($notifications as $notification)
                <div class="list-group-item list-group-item-action {{ $notification->is_read ? '' : 'list-group-item-primary' }}">
                    <div class="d-flex w-100 justify-content-between align-items-start">
                        <div class="d-flex">
                            <!-- Icon -->
                            <div class="me-3">
                                @if(!$notification->is_read)
                                <div class="icon-circle bg-primary bg-opacity-10">
                                    <i class="fas fa-bell text-primary"></i>
                                </div>
                                @else
                                <div class="icon-circle bg-secondary bg-opacity-10">
                                    <i class="fas fa-bell-slash text-secondary"></i>
                                </div>
                                @endif
                            </div>
                            <!-- Content -->
                            <div>
                                <h6 class="mb-1 fw-{{ $notification->is_read ? 'normal' : 'bold' }}">
                                    {{ $notification->title }}
                                    @if(!$notification->is_read)
                                    <span class="badge bg-primary ms-1">New</span>
                                    @endif
                                </h6>
                                <p class="mb-1 text-muted">{{ $notification->message }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $notification->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                        <!-- Actions -->
                        <div>
                            @if(!$notification->is_read)
                            <form action="{{ route('student.notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Mark as Read">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @if($notifications->hasPages())
        <div class="card-footer bg-white">
            {{ $notifications->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
    @else
    <!-- No Notifications -->
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Notifications</h5>
            <p class="text-muted mb-4">
                You're all caught up! Notifications about your event registrations and activities will appear here.
            </p>
            <a href="{{ route('events.index') }}" class="btn btn-primary">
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

    .list-group-item-primary {
        background-color: rgba(78, 115, 223, 0.05);
        border-left: 3px solid #4e73df;
    }

    .list-group-item:hover {
        background-color: rgba(78, 115, 223, 0.1);
    }
</style>
@endpush
