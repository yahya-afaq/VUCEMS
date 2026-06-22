<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Public Routes (No Authentication Required)
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Unauthorized Page
Route::get('/unauthorized', function () {
    return view('errors.unauthorized');
})->name('unauthorized');

// Public Event Browsing
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');

// AJAX Event Search
Route::get('/events/search', [EventController::class, 'search'])->name('events.search');

// Search
Route::get('/search', function () {
    return view('public.search');
})->name('search');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (All Roles)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications (All authenticated users)
    Route::get('/notifications', function () {
        return view('notifications.index');
    })->name('notifications.index');
    
    Route::patch('/notifications/{id}/read', function ($id) {
        // Mark notification as read
    })->name('notifications.read');
    
    Route::patch('/notifications/read-all', function () {
        // Mark all notifications as read
    })->name('notifications.read-all');
});

/*
|--------------------------------------------------------------------------
| Student Routes (Student Role Only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    
    // Student Dashboard
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');

    // Registration History
    Route::get('/history', [StudentController::class, 'history'])->name('history');

    // My Registrations
    Route::get('/my-registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    
    Route::post('/events/{id}/register', [RegistrationController::class, 'store'])->name('registrations.store');
    
    Route::post('/registrations/{id}/cancel', [RegistrationController::class, 'cancel'])->name('registrations.cancel');
    
    Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

    // Feedback
    Route::get('/events/{id}/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
    
    Route::post('/events/{id}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // Notifications
    Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [StudentController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [StudentController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread-count', [StudentController::class, 'unreadCount'])->name('notifications.unread-count');
});

/*
|--------------------------------------------------------------------------
| Organizer Routes (Organizer Role Only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'organizer'])->prefix('organizer')->name('organizer.')->group(function () {
    
    // Organizer Dashboard
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');

    // My Events
    Route::get('/events', [OrganizerController::class, 'events'])->name('events.index');
    
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    
    Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
    
    Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
    
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    // Event Registrations
    Route::get('/events/{id}/registrations', [RegistrationController::class, 'eventRegistrations'])->name('events.registrations');
    
    Route::get('/events/{id}/registrations/search', [RegistrationController::class, 'searchRegistrations'])->name('events.registrations.search');
    
    Route::get('/events/{id}/registrations/export', [RegistrationController::class, 'exportRegistrations'])->name('events.registrations.export');

    // Event Feedback
    Route::get('/events/{id}/feedback', [FeedbackController::class, 'organizerView'])->name('events.feedback');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Admin Role Only)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    
    Route::get('/users/search', [AdminController::class, 'searchUsers'])->name('users.search');
    
    Route::patch('/users/{id}/role', [AdminController::class, 'updateRole'])->name('users.update-role');
    
    Route::patch('/users/{id}/toggle-status', [AdminController::class, 'toggleStatus'])->name('users.toggle-status');
    
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Category Management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    
    Route::get('/categories/{id}', [AdminController::class, 'getCategory'])->name('categories.show');
    
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // All Events Management
    Route::get('/events', [AdminController::class, 'events'])->name('events.index');
    
    Route::patch('/events/{id}/status', [AdminController::class, 'updateEventStatus'])->name('events.update-status');
    
    Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])->name('events.destroy');

    // Reports
    Route::get('/reports', function () {
        return view('admin.reports.index');
    })->name('reports.index');
    
    Route::get('/reports/events', function () {
        $stats = [
            'total' => \App\Models\Event::count(),
            'upcoming' => \App\Models\Event::where('status', 'upcoming')->count(),
            'ongoing' => \App\Models\Event::where('status', 'ongoing')->count(),
            'completed' => \App\Models\Event::where('status', 'completed')->count(),
        ];
        return view('admin.reports.events', compact('stats'));
    })->name('reports.events');
    
    Route::get('/reports/users', function () {
        $stats = [
            'total' => \App\Models\User::count(),
            'admins' => \App\Models\User::where('role', 'admin')->count(),
            'organizers' => \App\Models\User::where('role', 'organizer')->count(),
            'students' => \App\Models\User::where('role', 'student')->count(),
        ];
        return view('admin.reports.users', compact('stats'));
    })->name('reports.users');
    
    Route::get('/reports/registrations', function () {
        $stats = [
            'total' => \App\Models\Registration::count(),
            'active' => \App\Models\Registration::where('status', 'registered')->count(),
            'cancelled' => \App\Models\Registration::where('status', 'cancelled')->count(),
            'this_month' => \App\Models\Registration::whereMonth('created_at', now()->month)->count(),
        ];
        return view('admin.reports.registrations', compact('stats'));
    })->name('reports.registrations');

    // Analytics
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');

    // Notifications/Announcements
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/send', [AdminController::class, 'sendAnnouncement'])->name('notifications.send');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
