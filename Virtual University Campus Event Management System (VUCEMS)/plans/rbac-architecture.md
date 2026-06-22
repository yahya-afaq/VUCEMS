# Role-Based Access Control (RBAC) Architecture Plan

## VUCEMS - Virtual University Campus Event Management System

---

## 1. Overview

This document outlines the complete Role-Based Access Control system for VUCEMS, including role definitions, permissions, middleware implementation, route grouping, and security best practices.

---

## 2. Role Definitions

### 2.1 The Three Roles

| Role | Description | Access Level |
|------|-------------|--------------|
| **Student** | Regular university students who browse and register for events | Limited |
| **Organizer** | Faculty/staff who create and manage events | Moderate |
| **Admin** | System administrators with full access | Full |

---

## 3. Detailed Permissions Matrix

### 3.1 Student Permissions

| Action | Permission |
|--------|------------|
| View published events | ✅ Yes |
| Register for events | ✅ Yes |
| Cancel own registration | ✅ Yes |
| View own registrations | ✅ Yes |
| Submit feedback for attended events | ✅ Yes |
| View own notifications | ✅ Yes |
| Update own profile | ✅ Yes |
| View event details | ✅ Yes |
| Create events | ❌ No |
| Edit events | ❌ No |
| Delete events | ❌ No |
| Manage users | ❌ No |
| Access admin panel | ❌ No |

### 3.2 Organizer Permissions

| Action | Permission |
|--------|------------|
| All Student permissions | ✅ Yes |
| Create events | ✅ Yes |
| Edit own events | ✅ Yes |
| Delete own events | ✅ Yes |
| View registrations for own events | ✅ Yes |
| Export registration lists | ✅ Yes |
| Send event notifications | ✅ Yes |
| Manage event categories | ❌ No (Admin only) |
| Edit other organizers events | ❌ No |
| Manage users | ❌ No |
| Access admin panel | ❌ No |

### 3.3 Admin Permissions

| Action | Permission |
|--------|------------|
| All Organizer permissions | ✅ Yes |
| Manage all events | ✅ Yes |
| Manage categories | ✅ Yes |
| Manage users (CRUD) | ✅ Yes |
| Activate/deactivate users | ✅ Yes |
| View system reports | ✅ Yes |
| Access admin dashboard | ✅ Yes |
| Manage all registrations | ✅ Yes |
| Send system-wide notifications | ✅ Yes |

---

## 4. Middleware Implementation Strategy

### 4.1 Recommended Approach: Custom Role Middleware

Laravel provides flexible middleware options. For VUCEMS, we recommend creating **custom role middleware** for clean, reusable access control.

#### Files to Create:

```
app/Http/Middleware/
├── CheckRole.php           # Generic role checker
├── CheckAdmin.php          # Admin-only middleware
├── CheckOrganizer.php      # Organizer+Admin middleware
└── CheckStudent.php        # Student+Organizer+Admin middleware (any authenticated)
```

### 4.2 Middleware Logic Flow

```mermaid
flowchart TD
    A[Request] --> B{Authenticated?}
    B -->|No| C[Redirect to Login]
    B -->|Yes| D{Check Role Middleware}
    D -->|Student| E{Student Route?}
    D -->|Organizer| F{Organizer Route?}
    D -->|Admin| G{Admin Route?}
    E -->|Yes| H[Allow Access]
    E -->|No| I[403 Forbidden]
    F -->|Yes| H
    F -->|No| I
    G -->|Yes| H
    G -->|No| I
```

### 4.3 Middleware Registration

Register in `app/Http/Kernel.php`:

```php
protected $middlewareAliases = [
    // ... existing aliases
    'role' => \App\Http\Middleware\CheckRole::class,
    'admin' => \App\Http\Middleware\CheckAdmin::class,
    'organizer' => \App\Http\Middleware\CheckOrganizer::class,
];
```

---

## 5. Route Grouping Strategy

### 5.1 Route Structure Overview

```mermaid
flowchart LR
    subgraph Public Routes
        A[Landing Page]
        B[Event List]
        C[Login/Register]
    end
    
    subgraph Authenticated Routes
        D[Dashboard]
        E[Profile]
        F[Notifications]
    end
    
    subgraph Student Routes
        G[My Registrations]
        H[Event Registration]
        I[Submit Feedback]
    end
    
    subgraph Organizer Routes
        J[My Events]
        K[Create Event]
        L[Edit Event]
        M[View Registrations]
    end
    
    subgraph Admin Routes
        N[User Management]
        O[Category Management]
        P[All Events]
        Q[Reports]
    end
```

### 5.2 Route Groups in web.php

```
routes/web.php Structure:

├── Public Routes (no middleware)
│   ├── /                    → Landing page
│   ├── /events              → Browse events
│   ├── /events/{id}         → Event details
│   ├── /login               → Login form
│   └── /register            → Registration form
│
├── Authenticated Routes (auth middleware)
│   ├── /dashboard           → Role-based dashboard
│   ├── /profile             → Profile management
│   └── /notifications       → User notifications
│
├── Student Routes (auth + student role)
│   ├── /my-registrations    → List user registrations
│   ├── /events/{id}/register → Register for event
│   └── /events/{id}/feedback → Submit feedback
│
├── Organizer Routes (auth + organizer/admin role)
│   ├── /my-events           → Organizer's events
│   ├── /events/create       → Create event form
│   ├── /events/{id}/edit    → Edit own event
│   └── /events/{id}/registrations → View registrations
│
└── Admin Routes (auth + admin role)
    ├── /admin               → Admin dashboard
    ├── /admin/users         → User management
    ├── /admin/categories    → Category management
    └── /admin/reports       → System reports
```

### 5.3 Route Group Examples

```php
// Public routes
Route::get('/', [LandingController::class, 'index']);

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    // Student-only routes
    Route::middleware(['role:student'])->group(function () {
        Route::resource('my-registrations', RegistrationController::class);
    });
    
    // Organizer routes (organizer OR admin)
    Route::middleware(['role:organizer,admin'])->group(function () {
        Route::resource('my-events', OrganizerEventController::class);
    });
    
    // Admin-only routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);
    });
});
```

---

## 6. Role Check Locations

### 6.1 Multi-Layer Security Approach

For maximum security, role checks should happen at **multiple layers**:

```mermaid
flowchart TB
    subgraph Layer 1 - Route Middleware
        A1[Block unauthorized route access]
    end
    
    subgraph Layer 2 - Controller
        B1[Authorize specific actions]
        B2[Check resource ownership]
    end
    
    subgraph Layer 3 - Blade Views
        C1[Hide unauthorized UI elements]
        C2[Conditionally show/hide buttons]
    end
    
    A1 --> B1 --> C1
```

### 6.2 Detailed Layer Breakdown

#### Layer 1: Route Middleware (Primary Defense)

**Purpose:** Block access at the routing level before reaching controllers

**When to use:** 
- All protected routes
- Role-specific route groups

**Implementation:**
```php
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin routes
});
```

#### Layer 2: Controller Authorization (Business Logic)

**Purpose:** Validate permissions for specific actions and resource ownership

**When to use:**
- Checking if user owns a resource
- Complex permission logic
- Before saving/deleting data

**Implementation Options:**

1. **Controller Constructor:**
```php
public function __construct()
{
    $this->middleware('role:admin')->except(['index', 'show']);
}
```

2. **Policy Classes (Recommended for resources):**
```php
// app/Policies/EventPolicy.php
public function update(User $user, Event $event): bool
{
    // Admin can update any event
    if ($user->isAdmin()) {
        return true;
    }
    
    // Organizer can only update own events
    return $user->id === $event->organizer_id;
}
```

3. **Controller Authorization:**
```php
public function edit(Event $event)
{
    $this->authorize('update', $event);
    return view('events.edit', compact('event'));
}
```

#### Layer 3: Blade Views (UI Layer)

**Purpose:** Hide UI elements that user cannot access

**When to use:**
- Showing/hiding buttons
- Conditional navigation menu items
- Displaying role-specific content

**Implementation:**
```blade
@can('update', $event)
    <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">
        Edit Event
    </a>
@endcan

@if(auth()->user()->isAdmin())
    <a href="{{ route('admin.index') }}" class="nav-link">
        Admin Panel
    </a>
@endif
```

### 6.3 Recommended Check Locations by Feature

| Feature | Route Middleware | Controller | Blade View |
|---------|-----------------|------------|------------|
| Admin Panel Access | ✅ Primary | ✅ Secondary | ✅ Hide nav link |
| Create Event | ✅ Primary | ✅ Validate | ✅ Hide button |
| Edit Event | ✅ Primary | ✅ Check ownership | ✅ Hide button |
| Delete Event | ✅ Primary | ✅ Check ownership | ✅ Hide button |
| Register for Event | ✅ Primary | ✅ Check capacity | ✅ Hide button |
| View Registrations | ✅ Primary | ✅ Check ownership | ✅ Hide link |
| User Management | ✅ Primary | ✅ Secondary | ✅ Hide menu |

---

## 7. Implementation Checklist

### 7.1 Files to Create

| File | Purpose |
|------|---------|
| `app/Http/Middleware/CheckRole.php` | Generic role checking middleware |
| `app/Policies/EventPolicy.php` | Event authorization logic |
| `app/Policies/RegistrationPolicy.php` | Registration authorization logic |
| `app/Policies/UserPolicy.php` | User management authorization |
| `app/Providers/AuthServiceProvider.php` | Register policies |

### 7.2 Files to Modify

| File | Changes |
|------|---------|
| `app/Http/Kernel.php` | Register middleware aliases |
| `routes/web.php` | Add route groups with middleware |
| `app/Models/User.php` | Add role helper methods (already done) |
| `resources/views/layouts/app.blade.php` | Add conditional navigation |

---

## 8. Security Best Practices

### 8.1 Do's ✅

1. **Always validate at middleware level** - First line of defense
2. **Use Policies for resource authorization** - Clean, reusable logic
3. **Check ownership in controllers** - Prevent unauthorized resource access
4. **Hide UI elements in views** - Better UX, but not security
5. **Never trust client-side checks alone** - Always validate server-side
6. **Log unauthorized access attempts** - Security auditing

### 8.2 Don'ts ❌

1. **Don't rely only on Blade checks** - Views can be bypassed
2. **Don't hardcode role IDs** - Use role names/constants
3. **Don't skip authorization for read operations** - Some data is sensitive
4. **Don't forget to test all role scenarios** - Security testing is critical

---

## 9. Role Hierarchy Visualization

```mermaid
flowchart TB
    subgraph Admin
        A1[Full System Access]
        A2[User Management]
        A3[Category Management]
        A4[All Events CRUD]
        A5[System Reports]
    end
    
    subgraph Organizer
        O1[Create Events]
        O2[Edit Own Events]
        O3[View Own Registrations]
        O4[Send Notifications]
    end
    
    subgraph Student
        S1[Browse Events]
        S2[Register for Events]
        S3[Submit Feedback]
        S4[View Own Registrations]
    end
    
    Admin --> Organizer
    Organizer --> Student
```

---

## 10. Next Steps for Implementation

1. **Create CheckRole middleware** - Generic role checker
2. **Register middleware in Kernel.php** - Add aliases
3. **Create Policy classes** - Event, Registration, User policies
4. **Update routes/web.php** - Add route groups
5. **Update navigation** - Conditional menu items
6. **Write tests** - Verify all role scenarios

---

## 11. Summary

| Aspect | Recommendation |
|--------|----------------|
| **Middleware** | Custom `CheckRole` middleware with flexible role parameters |
| **Route Groups** | Hierarchical: Public → Auth → Role-specific |
| **Authorization** | Laravel Policies for resource-level permissions |
| **UI Checks** | Blade `@can` directives and role conditionals |
| **Security Layers** | 3 layers: Middleware → Controller → View |

This architecture provides a robust, maintainable, and secure role-based access control system for VUCEMS.
