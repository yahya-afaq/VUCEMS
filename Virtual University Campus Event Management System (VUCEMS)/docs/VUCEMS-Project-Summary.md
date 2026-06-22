# VUCEMS - Virtual University Campus Event Management System

## Complete Project Documentation

**Built with:** Laravel 10, Bootstrap 5, MySQL, jQuery, Chart.js  
**Date:** February 2026  
**Developer:** AI-Assisted Development

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Architecture & Setup](#architecture--setup)
3. [Database Schema](#database-schema)
4. [Role-Based Access Control](#role-based-access-control)
5. [Features by Module](#features-by-module)
6. [Testing Guide](#testing-guide)
7. [Common Errors & Fixes](#common-errors--fixes)
8. [Commands Reference](#commands-reference)

---

## Project Overview

VUCEMS is a comprehensive event management system for universities that allows:
- **Students** to browse, register, and provide feedback for events
- **Organizers** to create and manage events, track registrations
- **Admins** to manage users, categories, and view system analytics

### Tech Stack
| Component | Technology |
|-----------|------------|
| Backend | Laravel 10 (PHP 8.2+) |
| Frontend | Bootstrap 5, jQuery, Font Awesome 6 |
| Charts | Chart.js (CDN) |
| Database | MySQL |
| Authentication | Laravel Breeze |
| Email | SMTP (Mailtrap for testing) |

---

## Architecture & Setup

### Folder Structure
```
vucems/
├── app/
│   ├── Console/Commands/
│   │   ├── SendEventReminders.php
│   │   └── UpdateEventStatuses.php
│   ├── Http/Controllers/
│   │   ├── AdminController.php
│   │   ├── EventController.php
│   │   ├── FeedbackController.php
│   │   ├── HomeController.php
│   │   ├── OrganizerController.php
│   │   ├── RegistrationController.php
│   │   └── StudentController.php
│   ├── Http/Middleware/
│   │   ├── CheckRole.php
│   │   ├── IsAdmin.php
│   │   ├── IsOrganizer.php
│   │   └── IsStudent.php
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Event.php
│   │   ├── Feedback.php
│   │   ├── Notification.php
│   │   ├── Registration.php
│   │   └── User.php
│   └── Policies/
│       ├── EventPolicy.php
│       ├── RegistrationPolicy.php
│       └── UserPolicy.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_categories_table.php
│   │   ├── 2024_01_01_000003_create_events_table.php
│   │   ├── 2024_01_01_000006_create_registrations_table.php
│   │   ├── 2024_01_01_000007_create_feedbacks_table.php
│   │   └── 2024_01_01_000008_create_notifications_table.php
│   └── seeders/
│       ├── AdminSeeder.php
│       ├── CategorySeeder.php
│       ├── DatabaseSeeder.php
│       ├── EventSeeder.php
│       ├── OrganizerSeeder.php
│       └── StudentSeeder.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php
│   │   └── guest.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── analytics.blade.php
│   │   ├── notifications.blade.php
│   │   ├── categories/index.blade.php
│   │   ├── events/index.blade.php
│   │   ├── users/index.blade.php
│   │   └── reports/
│   │       ├── index.blade.php
│   │       ├── events.blade.php
│   │       ├── users.blade.php
│   │       └── registrations.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   ├── forgot-password.blade.php
│   │   ├── reset-password.blade.php
│   │   ├── confirm-password.blade.php
│   │   └── verify-email.blade.php
│   ├── events/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── organizer/events/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── registrations.blade.php
│   └── student/
│       ├── dashboard.blade.php
│       ├── history.blade.php
│       ├── notifications.blade.php
│       ├── registrations/index.blade.php
│       └── feedback/create.blade.php
└── routes/
    └── web.php
```

---

## Database Schema

### Users Table
```sql
- id (PK)
- name
- email (unique)
- role (enum: 'student', 'organizer', 'admin')
- is_active (boolean)
- profile_picture (nullable)
- timestamps
```

### Categories Table
```sql
- id (PK)
- name
- description
- icon
- color
- is_active (boolean)
- timestamps
```

### Events Table
```sql
- id (PK)
- title
- description
- date
- time
- location
- online_link (nullable)
- capacity
- status (enum: 'upcoming', 'ongoing', 'completed', 'cancelled')
- banner_image (nullable)
- category_id (FK)
- organizer_id (FK)
- timestamps
```

### Registrations Table
```sql
- id (PK)
- user_id (FK)
- event_id (FK)
- status (enum: 'registered', 'cancelled')
- timestamps
```

### Feedbacks Table
```sql
- id (PK)
- user_id (FK)
- event_id (FK)
- rating (1-5)
- comment (nullable)
- timestamps
```

### Notifications Table
```sql
- id (PK)
- user_id (FK)
- title
- message
- type
- is_read (boolean)
- timestamps
```

---

## Role-Based Access Control

### Middleware
| Middleware | Purpose |
|------------|---------|
| `CheckRole` | Generic role checker |
| `IsAdmin` | Admin-only access |
| `IsOrganizer` | Organizer-only access |
| `IsStudent` | Student-only access |

### Policies
| Policy | Methods |
|--------|---------|
| `EventPolicy` | create, update, delete |
| `RegistrationPolicy` | register, cancel |
| `UserPolicy` | updateRole, toggleStatus, delete |

### Route Groups
```php
// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () { ... });

// Organizer routes
Route::middleware(['auth', 'organizer'])->prefix('organizer')->group(function () { ... });

// Student routes
Route::middleware(['auth', 'student'])->prefix('student')->group(function () { ... });
```

---

## Features by Module

### Guest Features
- [x] View homepage with featured events
- [x] Browse all events with pagination
- [x] Search events by title, location, category
- [x] Filter events by category
- [x] View event details
- [x] Register new account (Student role)
- [x] Login with role-based redirect

### Student Features
- [x] Dashboard with stats and recommendations
- [x] Register for events
- [x] Cancel registration (with modal confirmation)
- [x] View registration history
- [x] Submit feedback with star rating
- [x] View notifications
- [x] Email confirmation on registration
- [x] Email reminders (scheduled)

### Organizer Features
- [x] Dashboard with event stats
- [x] Create events with banner upload
- [x] Edit events
- [x] Delete events (with modal)
- [x] View event registrations
- [x] Export registrations to CSV
- [x] View event feedback

### Admin Features
- [x] Dashboard with Chart.js charts
- [x] User management (CRUD)
- [x] Change user roles
- [x] Toggle user active status
- [x] Category management (AJAX CRUD)
- [x] Manage all events
- [x] System analytics
- [x] Send announcements
- [x] Reports section

---

## Testing Guide

### Demo Credentials
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@vucems.com | admin123 |
| Organizer | aisha.rahman@vucems.com | password |
| Student | ahmed.khan@vucems.com | password |

### Testing Checklist

#### Guest Tests
- [ ] Homepage loads correctly
- [ ] Events list displays with pagination
- [ ] Search functionality works
- [ ] Category filter works
- [ ] Event detail page shows correct info
- [ ] Register form creates student account
- [ ] Login redirects to correct dashboard

#### Student Tests
- [ ] Dashboard shows stats
- [ ] Can register for event
- [ ] Registration confirmation email sent
- [ ] Can cancel registration
- [ ] Can submit feedback (after event completes)
- [ ] Notifications display correctly
- [ ] Bell icon shows unread count

#### Organizer Tests
- [ ] Dashboard shows event stats
- [ ] Can create event with banner
- [ ] Can edit event
- [ ] Can delete event
- [ ] Can view registrations
- [ ] CSV export works
- [ ] Can view feedback

#### Admin Tests
- [ ] Dashboard charts load
- [ ] Can filter users by role/status
- [ ] Can change user roles
- [ ] Can toggle user status
- [ ] Can delete users
- [ ] Category CRUD works
- [ ] Can update event status
- [ ] Analytics page loads
- [ ] Announcements send to all users

### Email Testing with Mailtrap

1. Create account at https://mailtrap.io
2. Create inbox "VUCEMS"
3. Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@vucems.com"
```
4. Clear config: `php artisan config:clear`
5. Register for event and check Mailtrap inbox

---

## Common Errors & Fixes

### 1. Class Not Found
```
Error: Class "App\Http\Controllers\Auth" not found
Fix: Add use statement
use Illuminate\Support\Facades\Auth;
```

### 2. Column Not Found
```
Error: Column 'status' not found
Fix: Use correct column name
$user->status → $user->is_active
```

### 3. View Not Found
```
Error: View [admin.reports.index] not found
Fix: Create the blade file
resources/views/admin/reports/index.blade.php
```

### 4. Route Not Defined
```
Error: Route [welcome] not defined
Fix: Use correct route name
route('welcome') → route('home')
```

### 5. Foreign Key Constraint
```
Error: Foreign key constraint fails
Fix: Ensure related record exists
```

### 6. CSRF Token Mismatch
```
Error: 419 Page Expired
Fix: Add @csrf to forms
<form method="POST">@csrf</form>
```

### 7. Method Not Allowed
```
Error: 405 Method Not Allowed
Fix: Use correct HTTP method
@method('PUT') or @method('DELETE')
```

### 8. Model Not Found
```
Error: No query results for model
Fix: Use findOrFail()
$event = Event::findOrFail($id);
```

### 9. Permission Denied
```
Error: 403 Forbidden
Fix: Check Policy or middleware
```

### 10. Storage Link Missing
```
Error: Images not loading
Fix: php artisan storage:link
```

---

## Commands Reference

### Development Commands
```bash
# Start server
php artisan serve

# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Fresh migrate + seed
php artisan migrate:fresh --seed

# Clear all cache
php artisan optimize:clear

# Clear specific cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Create storage link
php artisan storage:link
```

### Scheduler Commands
```bash
# Run scheduler manually
php artisan schedule:run

# Run specific command
php artisan events:update-status
php artisan events:send-reminders

# List scheduled tasks
php artisan schedule:list

# Test scheduler
php artisan schedule:work
```

### Production Commands
```bash
# Cache for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize
php artisan optimize
```

---

## Project Files Summary

### Controllers Created
- `AdminController.php` - Admin dashboard, users, categories, events, analytics
- `EventController.php` - Public event browsing
- `FeedbackController.php` - Student feedback
- `HomeController.php` - Homepage
- `OrganizerController.php` - Organizer dashboard
- `RegistrationController.php` - Event registration
- `StudentController.php` - Student dashboard, history, notifications

### Migrations Created
- Users table with role ENUM
- Categories table
- Events table with status ENUM
- Registrations table
- Feedbacks table
- Notifications table

### Seeders Created
- AdminSeeder
- CategorySeeder
- StudentSeeder
- OrganizerSeeder
- EventSeeder
- DatabaseSeeder

### Commands Created
- `UpdateEventStatuses` - Auto-update event status hourly
- `SendEventReminders` - Send daily reminders at 8 AM

---

## Cron Job Setup (Production)

```bash
# Edit crontab
crontab -e

# Add this line
* * * * * cd /path-to-vucems && php artisan schedule:run >> /dev/null 2>&1
```

---

## License

This project was built for educational purposes as part of a Virtual University course project.

---

**Generated:** February 2026  
**Version:** 1.0.0
