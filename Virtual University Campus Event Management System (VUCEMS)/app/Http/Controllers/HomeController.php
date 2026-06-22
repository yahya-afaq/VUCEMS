<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total_events' => Event::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_organizers' => User::where('role', 'organizer')->count(),
            'upcoming_events' => Event::where('status', 'upcoming')->count(),
        ];

        // Get featured events (3 latest upcoming events)
        $featuredEvents = Event::with('category', 'organizer')
            ->where('status', 'upcoming')
            ->where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

        // Get categories with event count
        $categories = Category::withCount(['events' => function ($query) {
                $query->where('status', '!=', 'cancelled');
            }])
            ->having('events_count', '>', 0)
            ->get();

        return view('home', compact('stats', 'featuredEvents', 'categories'));
    }
}
