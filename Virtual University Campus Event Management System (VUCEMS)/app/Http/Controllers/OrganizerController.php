<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizerController extends Controller
{
    /**
     * Display the organizer dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Stats: Total Events Created
        $totalEvents = Event::where('organizer_id', $user->id)->count();

        // Stats: Total Registrations Across My Events
        $eventIds = Event::where('organizer_id', $user->id)->pluck('id');
        $totalRegistrations = Registration::whereIn('event_id', $eventIds)
            ->where('status', 'registered')
            ->count();

        // Stats: Average Feedback Rating
        $averageRating = Feedback::whereIn('event_id', $eventIds)
            ->avg('rating');
        $averageRating = $averageRating ? round($averageRating, 1) : 0;

        // Recent 5 events
        $recentEvents = Event::with('category')
            ->withCount(['registrations' => function ($query) {
                $query->where('status', 'registered');
            }])
            ->where('organizer_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Upcoming events count
        $upcomingEvents = Event::where('organizer_id', $user->id)
            ->where('status', 'upcoming')
            ->where('date', '>=', now()->format('Y-m-d'))
            ->count();

        // Completed events count
        $completedEvents = Event::where('organizer_id', $user->id)
            ->where('status', 'completed')
            ->count();

        return view('organizer.dashboard', compact(
            'totalEvents',
            'totalRegistrations',
            'averageRating',
            'recentEvents',
            'upcomingEvents',
            'completedEvents'
        ));
    }

    /**
     * Display all events created by the organizer.
     */
    public function events(Request $request)
    {
        $user = Auth::user();

        $query = Event::with('category')
            ->withCount(['registrations' => function ($query) {
                $query->where('status', 'registered');
            }])
            ->where('organizer_id', $user->id);

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        // Sort by date descending
        $query->orderBy('date', 'desc');

        // Paginate with 10 events per page
        $events = $query->paginate(10)->withQueryString();

        return view('organizer.events.index', compact('events'));
    }
}
