<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        // Stats Cards
        $totalUsers = User::count();
        $totalEvents = Event::count();
        $totalRegistrations = Registration::where('status', 'registered')->count();
        $totalCategories = Category::count();

        // Monthly Registrations for Last 6 Months (Bar Chart)
        $monthlyRegistrations = Registration::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->where('status', 'registered')
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Prepare data for bar chart
        $barChartLabels = [];
        $barChartData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');
            $barChartLabels[] = $monthName;
            
            $monthData = $monthlyRegistrations->firstWhere('month', $date->month);
            $barChartData[] = $monthData ? $monthData->count : 0;
        }

        // Events by Category (Pie Chart)
        $eventsByCategory = Event::select('category_id', DB::raw('COUNT(*) as count'))
            ->with('category')
            ->groupBy('category_id')
            ->get();

        // Prepare data for pie chart
        $pieChartLabels = [];
        $pieChartData = [];
        $pieChartColors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#C9CBCF', '#7BC225'];

        foreach ($eventsByCategory as $index => $item) {
            $pieChartLabels[] = $item->category->name ?? 'Uncategorized';
            $pieChartData[] = $item->count;
        }

        // Recent 5 Registrations
        $recentRegistrations = Registration::with(['user', 'event.category'])
            ->where('status', 'registered')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalEvents',
            'totalRegistrations',
            'totalCategories',
            'barChartLabels',
            'barChartData',
            'pieChartLabels',
            'pieChartData',
            'pieChartColors',
            'recentRegistrations'
        ));
    }

    /**
     * Display the user management page.
     */
    public function users(Request $request)
    {
        $query = User::withCount(['events', 'registrations']);

        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Filter by status (is_active column)
        if ($request->has('status') && $request->status) {
            $isActive = $request->status === 'active' ? 1 : 0;
            $query->where('is_active', $isActive);
        }

        // Sort by created_at descending
        $query->orderBy('created_at', 'desc');

        // Paginate with 15 users per page
        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Search users via AJAX.
     */
    public function searchUsers(Request $request)
    {
        $query = User::withCount(['events', 'registrations']);

        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Filter by status (is_active column)
        if ($request->has('status') && $request->status) {
            $isActive = $request->status === 'active' ? 1 : 0;
            $query->where('is_active', $isActive);
        }

        $query->orderBy('created_at', 'desc');
        $users = $query->take(50)->get();

        return response()->json([
            'success' => true,
            'count' => $users->count(),
            'users' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                    'joined' => \Carbon\Carbon::parse($user->created_at)->format('M d, Y'),
                    'events_count' => $user->events_count,
                    'registrations_count' => $user->registrations_count,
                ];
            }),
        ]);
    }

    /**
     * Update user role.
     */
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Cannot change own role
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $request->validate([
            'role' => 'required|in:student,organizer,admin',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', "Role for '{$user->name}' has been updated to " . ucfirst($request->role) . ".");
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // Cannot deactivate self
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $newStatus = !$user->is_active;
        $user->update(['is_active' => $newStatus]);

        $statusText = $newStatus ? 'activated' : 'deactivated';
        return back()->with('success', "Account for '{$user->name}' has been {$statusText}.");
    }

    /**
     * Delete a user.
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        // Cannot delete self
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$userName}' has been deleted successfully.");
    }

    /**
     * Display all events for admin management.
     */
    public function events(Request $request)
    {
        $query = Event::with(['category', 'organizer'])
            ->withCount(['registrations' => function ($q) {
                $q->where('status', 'registered');
            }]);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        // Sort by date descending
        $query->orderBy('date', 'desc');

        // Paginate with 15 events per page
        $events = $query->paginate(15)->withQueryString();

        // Get all categories for filter
        $categories = Category::all();

        return view('admin.events.index', compact('events', 'categories'));
    }

    /**
     * Update event status via AJAX.
     */
    public function updateEventStatus(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
        ]);

        $event->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => "Event status updated to " . ucfirst($request->status),
            'status' => $request->status,
        ]);
    }

    /**
     * Delete an event.
     */
    public function destroyEvent($id)
    {
        $event = Event::findOrFail($id);

        // Delete banner image if exists
        if ($event->banner_image) {
            \Storage::disk('public')->delete($event->banner_image);
        }

        $eventTitle = $event->title;
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', "Event '{$eventTitle}' has been deleted successfully.");
    }

    /**
     * Display all categories for admin management.
     */
    public function categories()
    {
        $categories = Category::withCount('events')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Store a new category via AJAX.
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Category '{$category->name}' has been created successfully!",
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'events_count' => 0,
            ],
        ]);
    }

    /**
     * Get category details for editing via AJAX.
     */
    public function getCategory($id)
    {
        $category = Category::withCount('events')->findOrFail($id);

        return response()->json([
            'success' => true,
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'events_count' => $category->events_count,
            ],
        ]);
    }

    /**
     * Update a category via AJAX.
     */
    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string|max:500',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Category '{$category->name}' has been updated successfully!",
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
            ],
        ]);
    }

    /**
     * Delete a category via AJAX.
     */
    public function destroyCategory($id)
    {
        $category = Category::withCount('events')->findOrFail($id);

        // Check if category has events
        if ($category->events_count > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete '{$category->name}' because it has {$category->events_count} event(s) associated with it. Please reassign or delete those events first.",
            ], 422);
        }

        $categoryName = $category->name;
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => "Category '{$categoryName}' has been deleted successfully!",
        ]);
    }

    /**
     * Display system analytics page.
     */
    public function analytics()
    {
        // 1. Events per Category (Bar Chart)
        $eventsPerCategory = Event::select('category_id', DB::raw('COUNT(*) as count'))
            ->with('category')
            ->groupBy('category_id')
            ->get();

        $categoryLabels = $eventsPerCategory->map(fn($item) => $item->category->name ?? 'Uncategorized')->toArray();
        $categoryData = $eventsPerCategory->map(fn($item) => $item->count)->toArray();

        // 2. New User Registrations per Month (Line Chart - Last 12 Months)
        $userRegistrations = User::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(12)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $monthLabels = [];
        $monthData = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');
            $monthLabels[] = $monthName;
            
            $monthRecord = $userRegistrations->firstWhere('month', $date->month);
            $monthData[] = $monthRecord ? $monthRecord->count : 0;
        }

        // 3. Events by Status (Pie Chart)
        $eventsByStatus = Event::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        $statusLabels = $eventsByStatus->map(fn($item) => ucfirst($item->status))->toArray();
        $statusData = $eventsByStatus->map(fn($item) => $item->count)->toArray();
        $statusColors = ['#36A2EB', '#FF6384', '#4BC0C0', '#FFCE56'];

        // 4. Top 5 Most Popular Events (by registration count)
        $popularEvents = Event::with('category', 'organizer')
            ->withCount(['registrations' => fn($q) => $q->where('status', 'registered')])
            ->orderByDesc('registrations_count')
            ->take(5)
            ->get();

        // 5. Top 5 Most Active Organizers (by event count)
        $topOrganizers = User::withCount('events')
            ->where('role', 'organizer')
            ->orderByDesc('events_count')
            ->take(5)
            ->get();

        return view('admin.analytics', compact(
            'categoryLabels',
            'categoryData',
            'monthLabels',
            'monthData',
            'statusLabels',
            'statusData',
            'statusColors',
            'popularEvents',
            'topOrganizers'
        ));
    }

    /**
     * Display the notification/announcement form.
     */
    public function notifications()
    {
        // Get counts for display
        $studentsCount = User::where('role', 'student')->where('status', 'active')->count();
        $organizersCount = User::where('role', 'organizer')->where('status', 'active')->count();
        $totalUsersCount = User::where('status', 'active')->count();

        return view('admin.notifications', compact(
            'studentsCount',
            'organizersCount',
            'totalUsersCount'
        ));
    }

    /**
     * Send announcement to selected user groups.
     */
    public function sendAnnouncement(Request $request)
    {
        $request->validate([
            'target' => 'required|in:all_students,all_organizers,everyone',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Query users based on target selection
        $query = User::where('status', 'active');

        switch ($request->target) {
            case 'all_students':
                $query->where('role', 'student');
                break;
            case 'all_organizers':
                $query->where('role', 'organizer');
                break;
            case 'everyone':
                // No role filter - get all active users
                break;
        }

        $users = $query->get();
        $notificationCount = 0;

        // Create notification for each target user
        foreach ($users as $user) {
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'message' => $request->message,
                'is_read' => false,
                'type' => 'announcement',
            ]);
            $notificationCount++;
        }

        $targetLabel = match ($request->target) {
            'all_students' => 'students',
            'all_organizers' => 'organizers',
            'everyone' => 'users',
        };

        return redirect()->route('admin.notifications')
            ->with('success', "Notification sent to {$notificationCount} {$targetLabel}.");
    }
}
