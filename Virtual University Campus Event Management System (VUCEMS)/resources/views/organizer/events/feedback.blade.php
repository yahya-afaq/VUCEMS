@extends('layouts.app')

@section('title', 'Event Feedback - VUCEMS')
@section('page-title', 'Event Feedback')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Event Feedback</h4>
            <p class="text-muted mb-0">View feedback from event attendees</p>
        </div>
        <a href="{{ route('organizer.events.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to My Events
        </a>
    </div>

    <!-- Event Details Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-2 text-primary"></i>{{ $event->title }}
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Category</p>
                    <p class="fw-semibold">{{ $event->category->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Date</p>
                    <p class="fw-semibold">{{ $event->date->format('M d, Y') }}</p>
                </div>
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Location</p>
                    <p class="fw-semibold">{{ $event->location }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($totalFeedbacks > 0)
    <!-- Rating Summary Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-star me-2 text-warning"></i>Rating Summary
            </h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <!-- Average Rating Display -->
                <div class="col-md-4 text-center border-end">
                    <div class="display-1 fw-bold text-primary">{{ $averageRating }}</div>
                    <div class="mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($averageRating))
                                <i class="fas fa-star text-warning fa-lg"></i>
                            @elseif($i - 0.5 <= $averageRating)
                                <i class="fas fa-star-half-alt text-warning fa-lg"></i>
                            @else
                                <i class="far fa-star text-warning fa-lg"></i>
                            @endif
                        @endfor
                    </div>
                    <p class="text-muted mb-0">Based on {{ $totalFeedbacks }} review(s)</p>
                </div>

                <!-- Rating Breakdown -->
                <div class="col-md-8">
                    @foreach($ratingBreakdown as $stars => $data)
                    <div class="d-flex align-items-center mb-2">
                        <div class="me-2" style="width: 60px;">
                            <span class="text-muted">{{ $stars }}</span>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-warning" 
                                     role="progressbar" 
                                     style="width: {{ $data['percentage'] }}%"
                                     aria-valuenow="{{ $data['percentage'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        <div class="ms-2 text-muted" style="width: 60px;">
                            {{ $data['count'] }} ({{ $data['percentage'] }}%)
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback List -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-comments me-2 text-primary"></i>
                Feedback ({{ $totalFeedbacks }})
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Student</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feedbacks as $index => $feedback)
                        <tr>
                            <td>{{ $feedbacks->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">
                                        {{ strtoupper(substr($feedback->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $feedback->user->name }}</div>
                                        <small class="text-muted">{{ $feedback->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $feedback->rating)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                            </td>
                            <td>
                                @if($feedback->comment)
                                    <p class="mb-0">{{ $feedback->comment }}</p>
                                @else
                                    <span class="text-muted fst-italic">No comment provided</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($feedback->created_at)->format('M d, Y') }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($feedbacks->hasPages())
            <div class="card-footer bg-white">
                {{ $feedbacks->links() }}
            </div>
            @endif
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-comment-slash fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Feedback Yet</h5>
            <p class="text-muted mb-0">
                No attendees have submitted feedback for this event yet.
            </p>
            <p class="text-muted small mt-2">
                Feedback can only be submitted after an event is marked as completed.
            </p>
        </div>
    </div>
    @endif
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    background-color: #6c757d;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 16px;
}
</style>
@endsection
