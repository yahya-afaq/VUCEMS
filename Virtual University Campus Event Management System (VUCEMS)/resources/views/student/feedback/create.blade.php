@extends('layouts.app')

@section('title', 'Submit Feedback - VUCEMS')
@section('page-title', 'Submit Event Feedback')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Event Info Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>Event Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="fw-bold text-primary mb-2">{{ $event->title }}</h4>
                            <p class="text-muted mb-3">{{ $event->category->name ?? 'Uncategorized' }}</p>
                            <div class="row">
                                <div class="col-sm-6 mb-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-calendar me-1"></i>Date
                                    </small>
                                    <strong>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</strong>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-clock me-1"></i>Time
                                    </small>
                                    <strong>{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</strong>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-map-marker-alt me-1"></i>Location
                                    </small>
                                    <strong>{{ $event->location }}</strong>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-user-tie me-1"></i>Organizer
                                    </small>
                                    <strong>{{ $event->organizer->name ?? 'Unknown' }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-light rounded p-3">
                                <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                                <p class="mb-0 text-success fw-semibold">Completed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feedback Form -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-star me-2 text-warning"></i>Share Your Feedback
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Your feedback helps us improve future events. Please take a moment to share your experience.
                    </p>

                    <form action="{{ route('student.feedback.store', $event->id) }}" method="POST">
                        @csrf

                        <!-- Star Rating -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                How would you rate this event? <span class="text-danger">*</span>
                            </label>
                            <div class="star-rating-container">
                                <div class="star-rating" id="starRating">
                                    <input type="hidden" name="rating" id="ratingInput" value="">
                                    
                                    <span class="star" data-rating="1">
                                        <i class="far fa-star"></i>
                                    </span>
                                    <span class="star" data-rating="2">
                                        <i class="far fa-star"></i>
                                    </span>
                                    <span class="star" data-rating="3">
                                        <i class="far fa-star"></i>
                                    </span>
                                    <span class="star" data-rating="4">
                                        <i class="far fa-star"></i>
                                    </span>
                                    <span class="star" data-rating="5">
                                        <i class="far fa-star"></i>
                                    </span>
                                </div>
                                <div class="rating-text mt-2">
                                    <span id="ratingText" class="text-muted">Click to rate</span>
                                </div>
                            </div>
                            @error('rating')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Comment -->
                        <div class="mb-4">
                            <label for="comment" class="form-label fw-semibold">
                                Additional Comments (Optional)
                            </label>
                            <textarea name="comment" 
                                      id="comment" 
                                      class="form-control @error('comment') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="Share your thoughts about the event. What did you like? What could be improved?"
                                      maxlength="1000">{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <span id="charCount">0</span>/1000 characters
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('student.history') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .star-rating-container {
        padding: 15px;
        background-color: #f8f9fc;
        border-radius: 8px;
        border: 1px solid #e3e6f0;
    }

    .star-rating {
        display: inline-flex;
        gap: 5px;
    }

    .star {
        font-size: 2.5rem;
        cursor: pointer;
        color: #ddd;
        transition: color 0.2s ease, transform 0.1s ease;
    }

    .star:hover {
        transform: scale(1.1);
    }

    .star.active {
        color: #f6c23e;
    }

    .star.active i {
        font-weight: 900;
    }

    .star.hover i {
        font-weight: 900;
    }

    .rating-text {
        font-size: 0.9rem;
    }

    .rating-text .text-muted {
        transition: color 0.2s ease;
    }

    .rating-text .text-success {
        color: #1cc88a !important;
        font-weight: 600;
    }

    .rating-text .text-warning {
        color: #f6c23e !important;
        font-weight: 600;
    }

    .rating-text .text-danger {
        color: #e74a3b !important;
        font-weight: 600;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    const stars = $('.star');
    const ratingInput = $('#ratingInput');
    const ratingText = $('#ratingText');
    const commentTextarea = $('#comment');
    const charCount = $('#charCount');

    // Rating descriptions
    const ratingDescriptions = {
        1: { text: 'Poor - Needs significant improvement', class: 'text-danger' },
        2: { text: 'Fair - Below expectations', class: 'text-warning' },
        3: { text: 'Good - Met expectations', class: 'text-warning' },
        4: { text: 'Very Good - Above expectations', class: 'text-success' },
        5: { text: 'Excellent - Outstanding!', class: 'text-success' }
    };

    // Handle star hover
    stars.on('mouseenter', function() {
        const rating = $(this).data('rating');
        highlightStars(rating, true);
    });

    // Handle mouse leave from star container
    $('#starRating').on('mouseleave', function() {
        const currentRating = parseInt(ratingInput.val()) || 0;
        highlightStars(currentRating, false);
    });

    // Handle star click
    stars.on('click', function() {
        const rating = $(this).data('rating');
        ratingInput.val(rating);
        highlightStars(rating, false);
        updateRatingText(rating);
    });

    // Highlight stars up to given rating
    function highlightStars(rating, isHover) {
        stars.each(function() {
            const starRating = $(this).data('rating');
            const icon = $(this).find('i');
            
            if (starRating <= rating) {
                $(this).addClass('active');
                if (isHover) {
                    $(this).addClass('hover');
                }
                icon.removeClass('far').addClass('fas');
            } else {
                $(this).removeClass('active hover');
                icon.removeClass('fas').addClass('far');
            }
        });
    }

    // Update rating text
    function updateRatingText(rating) {
        if (rating && ratingDescriptions[rating]) {
            const desc = ratingDescriptions[rating];
            ratingText.html(desc.text)
                .removeClass('text-muted text-success text-warning text-danger')
                .addClass(desc.class);
        } else {
            ratingText.html('Click to rate')
                .removeClass('text-success text-warning text-danger')
                .addClass('text-muted');
        }
    }

    // Character count for comment
    commentTextarea.on('input', function() {
        const length = $(this).val().length;
        charCount.text(length);
        
        if (length > 900) {
            charCount.addClass('text-danger');
        } else {
            charCount.removeClass('text-danger');
        }
    });

    // Form validation
    $('form').on('submit', function(e) {
        if (!ratingInput.val()) {
            e.preventDefault();
            alert('Please select a rating before submitting.');
            return false;
        }
    });
});
</script>
@endpush
