<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Mail\EventRegistrationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RegistrationController extends Controller
{
    /**
     * Display a listing of student's registrations.
     */
    public function index()
    {
        $registrations = Registration::with('event.category', 'event.organizer')
            ->where('user_id', Auth::id())
            ->where('status', 'registered')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('student.registrations.index', compact('registrations'));
    }

    /**
     * Store a new event registration.
     */
    public function store($eventId)
    {
        $user = Auth::user();
        $event = Event::findOrFail($eventId);

        // Validation Check 1: Is event status 'upcoming'?
        if ($event->status !== 'upcoming') {
            return back()->with('error', 'This event is not available for registration. Event status: ' . ucfirst($event->status));
        }

        // Validation Check 2: Is event date in the future?
        if ($event->date < now()->format('Y-m-d')) {
            return back()->with('error', 'This event has already passed and is no longer available for registration.');
        }

        // Validation Check 3: Is student already registered?
        $existingRegistration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->where('status', 'registered')
            ->first();

        if ($existingRegistration) {
            return back()->with('error', 'You are already registered for this event!');
        }

        // Validation Check 4: Is event at full capacity?
        $currentRegistrations = Registration::where('event_id', $event->id)
            ->where('status', 'registered')
            ->count();

        if ($currentRegistrations >= $event->capacity) {
            return back()->with('error', 'Sorry, this event has reached its maximum capacity. No more registrations are accepted.');
        }

        // All checks passed - create registration
        try {
            DB::beginTransaction();

            $registration = Registration::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'status' => 'registered',
                'registered_at' => now(),
            ]);

            // Create notification for the student
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Registration Successful',
                'message' => "You have successfully registered for '{$event->title}' on " . \Carbon\Carbon::parse($event->date)->format('M d, Y'),
                'is_read' => false,
            ]);

            // Create notification for the organizer
            \App\Models\Notification::create([
                'user_id' => $event->organizer_id,
                'title' => 'New Registration',
                'message' => "{$user->name} has registered for your event '{$event->title}'",
                'is_read' => false,
            ]);

            DB::commit();

            // Send confirmation email
            Mail::to($user->email)->send(new EventRegistrationMail($event, $user));

            return back()->with('success', "You have successfully registered for '{$event->title}'! A confirmation email has been sent to {$user->email}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred during registration. Please try again.');
        }
    }

    /**
     * Cancel (soft delete) a registration.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $registration = Registration::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->firstOrFail();

        $event = $registration->event;

        // Check if event hasn't passed yet
        if ($event->date < now()->format('Y-m-d')) {
            return back()->with('error', 'Cannot cancel registration for past events.');
        }

        try {
            DB::beginTransaction();

            // Update status to cancelled instead of deleting
            $registration->update(['status' => 'cancelled']);

            // Create notification for the student
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Registration Cancelled',
                'message' => "Your registration for '{$event->title}' has been cancelled.",
                'is_read' => false,
            ]);

            DB::commit();

            return back()->with('success', "Your registration for '{$event->title}' has been cancelled successfully.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while cancelling your registration. Please try again.');
        }
    }

    /**
     * Cancel registration via POST method (with modal confirmation).
     */
    public function cancel($id)
    {
        $user = Auth::user();
        
        $registration = Registration::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->firstOrFail();

        $event = $registration->event;

        // Check if event hasn't started yet (event date > today)
        if ($event->date <= now()->format('Y-m-d')) {
            return back()->with('error', 'Cannot cancel registration for events that have already started or passed.');
        }

        try {
            DB::beginTransaction();

            // Update status to cancelled
            $registration->update([
                'status' => 'cancelled',
            ]);

            // Create notification for the student
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Registration Cancelled',
                'message' => "Your registration for '{$event->title}' scheduled on " . \Carbon\Carbon::parse($event->date)->format('M d, Y') . " has been cancelled.",
                'is_read' => false,
            ]);

            // Create notification for the organizer
            \App\Models\Notification::create([
                'user_id' => $event->organizer_id,
                'title' => 'Registration Cancelled',
                'message' => "{$user->name} has cancelled their registration for your event '{$event->title}'",
                'is_read' => false,
            ]);

            DB::commit();

            return redirect()->route('student.dashboard')
                ->with('success', "Your registration for '{$event->title}' has been cancelled successfully. A spot is now available for other students.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while cancelling your registration. Please try again.');
        }
    }

    /**
     * Display registrations for an event (Organizer view).
     */
    public function eventRegistrations(Request $request, $eventId)
    {
        $user = Auth::user();
        
        $event = Event::with('category')->findOrFail($eventId);

        // Authorization: Only the event's creator can view registrations
        if ($event->organizer_id !== $user->id) {
            abort(403, 'You are not authorized to view registrations for this event.');
        }

        // Get registrations with student info
        $query = Registration::with('user')
            ->where('event_id', $eventId)
            ->where('status', 'registered');

        // Search by student name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sort by registration date descending
        $query->orderBy('created_at', 'desc');

        // Paginate with 15 registrations per page
        $registrations = $query->paginate(15)->withQueryString();

        // Total registered count
        $totalRegistered = Registration::where('event_id', $eventId)
            ->where('status', 'registered')
            ->count();

        return view('organizer.events.registrations', compact('event', 'registrations', 'totalRegistered'));
    }

    /**
     * Search registrations via AJAX.
     */
    public function searchRegistrations(Request $request, $eventId)
    {
        $user = Auth::user();
        
        $event = Event::findOrFail($eventId);

        // Authorization: Only the event's creator can search registrations
        if ($event->organizer_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $query = Registration::with('user')
            ->where('event_id', $eventId)
            ->where('status', 'registered');

        // Search by student name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $query->orderBy('created_at', 'desc');
        $registrations = $query->get();

        return response()->json([
            'success' => true,
            'count' => $registrations->count(),
            'registrations' => $registrations->map(function ($reg) {
                return [
                    'id' => $reg->id,
                    'student_name' => $reg->user->name,
                    'student_email' => $reg->user->email,
                    'registered_at' => \Carbon\Carbon::parse($reg->created_at)->format('M d, Y - g:i A'),
                    'status' => ucfirst($reg->status),
                ];
            }),
        ]);
    }

    /**
     * Export registrations to CSV.
     */
    public function exportRegistrations($eventId)
    {
        $user = Auth::user();
        
        $event = Event::findOrFail($eventId);

        // Authorization: Only the event's creator can export registrations
        if ($event->organizer_id !== $user->id) {
            abort(403, 'You are not authorized to export registrations for this event.');
        }

        // Get all registrations
        $registrations = Registration::with('user')
            ->where('event_id', $eventId)
            ->where('status', 'registered')
            ->orderBy('created_at', 'desc')
            ->get();

        // Generate CSV filename
        $filename = 'registrations_' . Str::slug($event->title) . '_' . date('Y-m-d_H-i') . '.csv';

        // Create a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'registrations_');
        $handle = fopen($tempFile, 'w');

        // Add BOM for UTF-8 compatibility with Excel
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Add CSV headers
        fputcsv($handle, ['Name', 'Email', 'Registration Date', 'Status']);

        // Add data rows
        foreach ($registrations as $registration) {
            fputcsv($handle, [
                $registration->user->name,
                $registration->user->email,
                \Carbon\Carbon::parse($registration->created_at)->format('M d, Y - g:i A'),
                ucfirst($registration->status),
            ]);
        }

        fclose($handle);

        // Return the file as a download response
        return response()->download($tempFile, $filename, [
            'Content-Type' => 'text/csv',
        ])->deleteFileAfterSend(true);
    }
}
