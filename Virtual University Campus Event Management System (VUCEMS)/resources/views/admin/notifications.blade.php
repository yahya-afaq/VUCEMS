@extends('layouts.app')

@section('title', 'Send Announcements - VUCEMS')
@section('page-title', 'Send Announcements')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="mb-4">
        <h4 class="mb-1">Send Announcements</h4>
        <p class="text-muted mb-0">Send notifications to students, organizers, or all users</p>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Announcement Form -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bullhorn me-2 text-primary"></i>
                        Compose Announcement
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.notifications.send') }}" method="POST">
                        @csrf

                        <!-- Target Selection -->
                        <div class="mb-4">
                            <label for="target" class="form-label fw-semibold">
                                <i class="fas fa-users me-1"></i>
                                Target Audience <span class="text-danger">*</span>
                            </label>
                            <select name="target" id="target" class="form-select @error('target') is-invalid @enderror" required>
                                <option value="">-- Select Target Audience --</option>
                                <option value="all_students" {{ old('target') == 'all_students' ? 'selected' : '' }}>
                                    All Students ({{ $studentsCount }} active)
                                </option>
                                <option value="all_organizers" {{ old('target') == 'all_organizers' ? 'selected' : '' }}>
                                    All Organizers ({{ $organizersCount }} active)
                                </option>
                                <option value="everyone" {{ old('target') == 'everyone' ? 'selected' : '' }}>
                                    Everyone ({{ $totalUsersCount }} active users)
                                </option>
                            </select>
                            @error('target')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Select the group of users who will receive this announcement.</div>
                        </div>

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                <i class="fas fa-heading me-1"></i>
                                Announcement Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}"
                                   maxlength="255"
                                   placeholder="Enter announcement title..."
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Maximum 255 characters.</div>
                        </div>

                        <!-- Message -->
                        <div class="mb-4">
                            <label for="message" class="form-label fw-semibold">
                                <i class="fas fa-message me-1"></i>
                                Message <span class="text-danger">*</span>
                            </label>
                            <textarea name="message" 
                                      id="message" 
                                      class="form-control @error('message') is-invalid @enderror" 
                                      rows="6"
                                      maxlength="1000"
                                      placeholder="Enter your announcement message..."
                                      required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text d-flex justify-content-between">
                                <span>Maximum 1000 characters.</span>
                                <span id="charCount">0 / 1000</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-1"></i>
                                Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>
                                Send Announcement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Panel -->
        <div class="col-lg-4 mb-4">
            <!-- User Statistics -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2 text-info"></i>
                        Active User Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <i class="fas fa-user-graduate text-primary me-2"></i>
                            Students
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $studentsCount }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <i class="fas fa-user-tie text-success me-2"></i>
                            Organizers
                        </div>
                        <span class="badge bg-success rounded-pill">{{ $organizersCount }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-users text-info me-2"></i>
                            Total Users
                        </div>
                        <span class="badge bg-info rounded-pill">{{ $totalUsersCount }}</span>
                    </div>
                </div>
            </div>

            <!-- Tips -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2 text-warning"></i>
                        Tips
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Use clear and concise titles
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Keep messages brief but informative
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Only active users will receive notifications
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Notifications appear in users' notification center
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            Users can mark notifications as read
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Character counter for message textarea
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');

    function updateCharCount() {
        const count = messageTextarea.value.length;
        charCount.textContent = count + ' / 1000';
        
        if (count > 900) {
            charCount.classList.add('text-danger');
            charCount.classList.remove('text-muted');
        } else {
            charCount.classList.remove('text-danger');
            charCount.classList.add('text-muted');
        }
    }

    messageTextarea.addEventListener('input', updateCharCount);
    
    // Initialize on page load
    updateCharCount();
</script>
@endpush
@endsection
