<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get all registrations for the student
        $registrations = Registration::with('event.category', 'event.organizer')
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->get();

        // Summary counts
        $totalRegistered = $registrations->count();
        $upcomingEvents = $registrations->filter(function ($reg) {
            return $reg->event && $reg->event->date >= now()->format('Y-m-d');
        })->count();
        $pastEvents = $registrations->filter(function ($reg) {
            return $reg->event && $reg->event->date < now()->format('Y-m-d');
        })->count();

        // Upcoming registered events (for table)
        $upcomingRegistrations = Registration::with('event.category', 'event.organizer')
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->whereHas('event', function ($query) {
                $query->where('date', '>=', now()->format('Y-m-d'))
                      ->where('status', 'upcoming');
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get categories the student has registered for
        $registeredCategoryIds = $registrations
            ->pluck('event.category_id')
            ->unique()
            ->filter()
            ->toArray();

        // Recommended events (events in same categories, not already registered)
        $registeredEventIds = $registrations->pluck('event_id')->toArray();
        
        $recommendedEvents = collect();
        if (!empty($registeredCategoryIds)) {
            $recommendedEvents = Event::with('category', 'organizer')
                ->whereIn('category_id', $registeredCategoryIds)
                ->whereNotIn('id', $registeredEventIds)
                ->where('status', 'upcoming')
                ->where('date', '>=', now()->format('Y-m-d'))
                ->orderBy('date', 'asc')
                ->take(4)
                ->get();
        }

        // If not enough recommended events, add some popular upcoming events
        if ($recommendedEvents->count() < 4) {
            $additionalEvents = Event::with('category', 'organizer')
                ->whereNotIn('id', $registeredEventIds)
                ->whereNotIn('id', $recommendedEvents->pluck('id')->toArray())
                ->where('status', 'upcoming')
                ->where('date', '>=', now()->format('Y-m-d'))
                ->withCount('registrations')
                ->orderBy('registrations_count', 'desc')
                ->take(4 - $recommendedEvents->count())
                ->get();
            
            $recommendedEvents = $recommendedEvents->merge($additionalEvents);
        }

        return view('student.dashboard', compact(
            'totalRegistered',
            'upcomingEvents',
            'pastEvents',
            'upcomingRegistrations',
            'recommendedEvents'
        ));
    }

    /**
     * Display the student's registration history.
     */
    public function history()
    {
        $user = Auth::user();

        // Get all registrations (both registered and cancelled)
        $registrations = Registration::with('event.category', 'event.organizer')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Get feedback given for events
        $feedbackGiven = \App\Models\Feedback::where('user_id', $user->id)
            ->pluck('event_id')
            ->toArray();

        return view('student.history', compact('registrations', 'feedbackGiven'));
    }

    /**
     * Display the student's notifications.
     */
    public function notifications()
    {
        $user = Auth::user();

        $notifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('student.notifications', compact('notifications'));
    }

    /**
     * Mark a notification as read.
     */
    public function markNotificationRead($id)
    {
        $user = Auth::user();

        $notification = \App\Models\Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsRead()
    {
        $user = Auth::user();

        \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Get unread notification count (AJAX).
     */
    public function unreadCount()
    {
        $user = Auth::user();

        $count = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
