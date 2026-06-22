<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Feedback;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Show the feedback form for a completed event.
     */
    public function create($eventId)
    {
        $user = Auth::user();
        $event = Event::with('category', 'organizer')->findOrFail($eventId);

        // Check 1: Is event status 'completed'?
        if ($event->status !== 'completed' && $event->date >= now()->format('Y-m-d')) {
            return redirect()->route('student.history')
                ->with('error', 'Feedback can only be submitted for completed events.');
        }

        // Check 2: Is student registered for this event?
        $registration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->where('status', 'registered')
            ->first();

        if (!$registration) {
            return redirect()->route('student.history')
                ->with('error', 'You can only submit feedback for events you have registered for.');
        }

        // Check 3: Has feedback already been given?
        $existingFeedback = Feedback::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if ($existingFeedback) {
            return redirect()->route('student.history')
                ->with('error', 'You have already submitted feedback for this event.');
        }

        return view('student.feedback.create', compact('event'));
    }

    /**
     * Store the feedback for an event.
     */
    public function store(Request $request, $eventId)
    {
        $user = Auth::user();
        $event = Event::findOrFail($eventId);

        // Validate input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Please select a rating.',
            'rating.min' => 'Rating must be at least 1 star.',
            'rating.max' => 'Rating cannot exceed 5 stars.',
            'comment.max' => 'Comment cannot exceed 1000 characters.',
        ]);

        // Check 1: Is student registered for this event?
        $registration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->where('status', 'registered')
            ->first();

        if (!$registration) {
            return redirect()->route('student.history')
                ->with('error', 'You can only submit feedback for events you have registered for.');
        }

        // Check 2: Has feedback already been given?
        $existingFeedback = Feedback::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if ($existingFeedback) {
            return redirect()->route('student.history')
                ->with('error', 'You have already submitted feedback for this event.');
        }

        // Create feedback
        Feedback::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('student.history')
            ->with('success', "Thank you for your feedback on '{$event->title}'! Your input helps us improve future events.");
    }

    /**
     * Display feedback for an event (Organizer view).
     */
    public function organizerView($eventId)
    {
        $user = Auth::user();
        
        $event = Event::with('category')->findOrFail($eventId);

        // Authorization: Only the event's creator can view feedback
        if ($event->organizer_id !== $user->id) {
            abort(403, 'You are not authorized to view feedback for this event.');
        }

        // Get all feedback with student info
        $feedbacks = Feedback::with('user')
            ->where('event_id', $eventId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate average rating
        $averageRating = Feedback::where('event_id', $eventId)->avg('rating');
        $averageRating = $averageRating ? round($averageRating, 1) : 0;

        // Calculate rating breakdown
        $totalFeedbacks = Feedback::where('event_id', $eventId)->count();
        $ratingBreakdown = [];
        
        for ($i = 5; $i >= 1; $i--) {
            $count = Feedback::where('event_id', $eventId)->where('rating', $i)->count();
            $percentage = $totalFeedbacks > 0 ? round(($count / $totalFeedbacks) * 100, 1) : 0;
            $ratingBreakdown[$i] = [
                'count' => $count,
                'percentage' => $percentage,
            ];
        }

        return view('organizer.events.feedback', compact(
            'event',
            'feedbacks',
            'averageRating',
            'totalFeedbacks',
            'ratingBreakdown'
        ));
    }
}
