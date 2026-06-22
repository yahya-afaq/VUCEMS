<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of upcoming events (public).
     */
    public function index(Request $request)
    {
        $query = Event::with('category', 'organizer')
            ->where('status', 'upcoming')
            ->where('date', '>=', now()->format('Y-m-d'));

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by search if provided
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Sort by date ascending
        $query->orderBy('date', 'asc');

        // Paginate with 9 events per page
        $events = $query->paginate(9)->withQueryString();

        // Get all categories for filter
        $categories = Category::all();

        return view('events.index', compact('events', 'categories'));
    }

    /**
     * Search events via AJAX with filters.
     */
    public function search(Request $request)
    {
        $query = Event::with('category', 'organizer')
            ->where('status', 'upcoming')
            ->where('date', '>=', now()->format('Y-m-d'));

        // Filter by search term (title)
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->where('date', '<=', $request->date_to);
        }

        // Sort by date ascending
        $query->orderBy('date', 'asc');

        // Get all matching events (no pagination for AJAX)
        $events = $query->get();

        // Return JSON response
        return response()->json([
            'success' => true,
            'count' => $events->count(),
            'events' => $events->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'description' => \Str::limit($event->description, 100),
                    'date' => \Carbon\Carbon::parse($event->date)->format('M d, Y'),
                    'time' => \Carbon\Carbon::parse($event->time)->format('g:i A'),
                    'location' => $event->location,
                    'capacity' => $event->capacity,
                    'registered' => $event->registrations()->where('status', 'registered')->count(),
                    'category' => $event->category ? [
                        'id' => $event->category->id,
                        'name' => $event->category->name,
                    ] : null,
                    'organizer' => $event->organizer ? $event->organizer->name : 'Unknown',
                    'url' => route('events.show', $event->id),
                ];
            }),
        ]);
    }

    /**
     * Display the specified event.
     */
    public function show($id)
    {
        $event = Event::with(['category', 'organizer', 'registrations'])
            ->findOrFail($id);

        // Check if user is registered (if authenticated)
        $isRegistered = false;
        if (auth()->check()) {
            $isRegistered = $event->registrations()
                ->where('user_id', auth()->id())
                ->where('status', 'registered')
                ->exists();
        }

        // Get registration count
        $registrationCount = $event->registrations()
            ->where('status', 'registered')
            ->count();

        // Check if event is full
        $isFull = $registrationCount >= $event->capacity;

        return view('events.show', compact('event', 'isRegistered', 'registrationCount', 'isFull'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $categories = Category::all();
        return view('organizer.events.create', compact('categories'));
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'location' => 'required|string|max:255',
            'online_link' => 'nullable|url|max:500',
            'capacity' => 'required|integer|min:1|max:10000',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Please enter an event title.',
            'description.required' => 'Please provide a description for your event.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category is invalid.',
            'date.required' => 'Please select an event date.',
            'date.after' => 'The event date must be in the future.',
            'time.required' => 'Please select an event time.',
            'location.required' => 'Please enter a location for your event.',
            'online_link.url' => 'Please enter a valid URL for the online link.',
            'capacity.required' => 'Please specify the maximum capacity.',
            'capacity.min' => 'Capacity must be at least 1.',
            'capacity.max' => 'Capacity cannot exceed 10,000.',
            'banner_image.image' => 'The banner must be an image file.',
            'banner_image.mimes' => 'The banner must be a JPEG, PNG, JPG, or GIF file.',
            'banner_image.max' => 'The banner image cannot exceed 2MB.',
        ]);

        // Handle banner image upload
        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $bannerPath = $request->file('banner_image')->store('banners', 'public');
        }

        // Create the event
        $event = Event::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'organizer_id' => Auth::id(),
            'date' => $validated['date'],
            'time' => $validated['time'],
            'location' => $validated['location'],
            'online_link' => $validated['online_link'] ?? null,
            'capacity' => $validated['capacity'],
            'banner_image' => $bannerPath,
            'status' => 'upcoming',
        ]);

        return redirect()->route('organizer.events.index')
            ->with('success', "Event '{$event->title}' has been created successfully!");
    }

    /**
     * Show the form for editing an event.
     */
    public function edit($id)
    {
        $event = Event::findOrFail($id);

        // Authorization: Only the event's creator can edit it
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'You are not authorized to edit this event.');
        }

        $categories = Category::all();
        return view('organizer.events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        // Authorization: Only the event's creator can update it
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'You are not authorized to update this event.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required|string|max:255',
            'online_link' => 'nullable|url|max:500',
            'capacity' => 'required|integer|min:1|max:10000',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
        ], [
            'title.required' => 'Please enter an event title.',
            'description.required' => 'Please provide a description for your event.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category is invalid.',
            'date.required' => 'Please select an event date.',
            'time.required' => 'Please select an event time.',
            'location.required' => 'Please enter a location for your event.',
            'online_link.url' => 'Please enter a valid URL for the online link.',
            'capacity.required' => 'Please specify the maximum capacity.',
            'capacity.min' => 'Capacity must be at least 1.',
            'capacity.max' => 'Capacity cannot exceed 10,000.',
            'banner_image.image' => 'The banner must be an image file.',
            'banner_image.mimes' => 'The banner must be a JPEG, PNG, JPG, or GIF file.',
            'banner_image.max' => 'The banner image cannot exceed 2MB.',
            'status.required' => 'Please select an event status.',
            'status.in' => 'The selected status is invalid.',
        ]);

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            // Delete old banner if exists
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $bannerPath = $request->file('banner_image')->store('banners', 'public');
        } else {
            // Keep the old banner image
            $bannerPath = $event->banner_image;
        }

        // Update the event
        $event->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'location' => $validated['location'],
            'online_link' => $validated['online_link'] ?? null,
            'capacity' => $validated['capacity'],
            'banner_image' => $bannerPath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('organizer.events.index')
            ->with('success', "Event '{$event->title}' has been updated successfully!");
    }

    /**
     * Delete the specified event.
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Authorization: Only the event's creator can delete it
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'You are not authorized to delete this event.');
        }

        // Delete banner image if exists
        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }

        $eventTitle = $event->title;
        
        // Delete the event (registrations will cascade delete due to foreign key constraint)
        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', "Event '{$eventTitle}' has been cancelled successfully!");
    }
}
