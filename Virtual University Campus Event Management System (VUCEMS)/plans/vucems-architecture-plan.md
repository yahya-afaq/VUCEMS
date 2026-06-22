# VUCEMS Architecture Plan
## Virtual University Campus Event Management System

---

## 1. Project Overview

**Project Name:** VUCEMS (Virtual University Campus Event Management System)  
**Framework:** Laravel 10  
**Frontend:** Blade Templates  
**Authentication:** Laravel Breeze (default authentication)

### User Roles
- **Students** - Browse events, register for events, view personal calendar
- **Faculty** - All student permissions + create/manage academic events
- **Event Organizers** - Create and manage events, view registration reports
- **Admins** - Full system access, user management, venue management, reports

### Core Features
- Event CRUD Operations
- Event Registration System
- Calendar View
- Notifications System
- Reports and Analytics
- Venue Management

---

## 2. Laravel Folder Structure

```
vucems/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                    # Authentication controllers
│   │   │   ├── Admin/                   # Admin-only controllers
│   │   │   │   ├── UserController.php
│   │   │   │   ├── VenueController.php
│   │   │   │   └── ReportController.php
│   │   │   ├── EventController.php
│   │   │   ├── RegistrationController.php
│   │   │   ├── CalendarController.php
│   │   │   ├── NotificationController.php
│   │   │   └── DashboardController.php
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php            # Role-based access control
│   │   │   └── CheckEventOwnership.php
│   │   └── Requests/                    # Form request validation
│   │       ├── StoreEventRequest.php
│   │       ├── UpdateEventRequest.php
│   │       └── StoreVenueRequest.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Event.php
│   │   ├── Category.php
│   │   ├── Registration.php
│   │   ├── Venue.php
│   │   ├── Notification.php
│   │   └── Role.php
│   │
│   ├── Services/                        # Business logic layer
│   │   ├── EventService.php
│   │   ├── RegistrationService.php
│   │   ├── NotificationService.php
│   │   └── ReportService.php
│   │
│   ├── Repositories/                    # Data access layer (optional)
│   │   ├── EventRepository.php
│   │   └── UserRepository.php
│   │
│   └── Policies/                        # Authorization policies
│       ├── EventPolicy.php
│       ├── VenuePolicy.php
│       └── RegistrationPolicy.php
│
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_roles_table.php
│   │   ├── create_categories_table.php
│   │   ├── create_venues_table.php
│   │   ├── create_events_table.php
│   │   ├── create_registrations_table.php
│   │   └── create_notifications_table.php
│   │
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── CategorySeeder.php
│       ├── AdminSeeder.php
│       └── VenueSeeder.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php            # Main layout
│       │   ├── admin.blade.php          # Admin layout
│       │   └── guest.blade.php          # Guest layout
│       ├── components/                  # Reusable Blade components
│       │   ├── event-card.blade.php
│       │   ├── notification-badge.blade.php
│       │   └── calendar-widget.blade.php
│       ├── admin/                       # Admin views
│       │   ├── users/
│       │   ├── venues/
│       │   └── reports/
│       ├── events/                      # Event views
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       ├── registrations/
│       ├── calendar/
│       ├── notifications/
│       └── dashboard/
│           ├── student.blade.php
│           ├── organizer.blade.php
│           └── admin.blade.php
│
├── routes/
│   ├── web.php                          # Main web routes
│   ├── admin.php                        # Admin routes (optional separate file)
│   └── api.php                          # API routes for AJAX calls
│
├── tests/
│   ├── Feature/
│   │   ├── EventTest.php
│   │   ├── RegistrationTest.php
│   │   └── AdminTest.php
│   └── Unit/
│       ├── EventServiceTest.php
│       └── RegistrationServiceTest.php
│
└── config/
    └── vucems.php                       # Custom configuration
```

---

## 3. Main Modules

### Module 1: Authentication & Authorization
**Purpose:** Handle user authentication and role-based access control

| Component | Description |
|-----------|-------------|
| User Model | Extended with role relationship |
| Role Model | Defines user roles (student, faculty, organizer, admin) |
| Middleware | CheckRole middleware for route protection |
| Policies | Authorization policies for resource actions |

### Module 2: User Management
**Purpose:** Admin management of users and roles

| Component | Description |
|-----------|-------------|
| UserController | CRUD operations for users (admin only) |
| User Profile | Users can update their own profile |
| Role Assignment | Admin can assign/change user roles |

### Module 3: Category Management
**Purpose:** Manage event categories/tags for organization

| Component | Description |
|-----------|-------------|
| Category Model | Stores category name, slug, color, description |
| CategoryController | CRUD operations for categories (admin only) |
| Event Filtering | Filter events by category |
| CategorySeeder | Pre-populate common categories |

### Module 4: Venue Management
**Purpose:** Manage event venues and facilities

| Component | Description |
|-----------|-------------|
| Venue Model | Stores venue details (name, capacity, location, facilities) |
| VenueController | CRUD operations for venues |
| Venue Availability | Check venue availability for event scheduling |
| VenuePolicy | Authorization for venue management |

### Module 5: Event Management
**Purpose:** Core event CRUD and management functionality

| Component | Description |
|-----------|-------------|
| Event Model | Event details, dates, venue, category, capacity, status |
| EventController | CRUD operations, filtering by category, search |
| EventService | Business logic for event operations |
| EventPolicy | Authorization (who can edit/delete events) |
| Event Status | Draft, Published, Cancelled, Completed states |
| Category Relationship | Each event belongs to one category |

### Module 5: Registration System
**Purpose:** Handle event registrations

| Component | Description |
|-----------|-------------|
| Registration Model | Links users to events with status |
| RegistrationController | Register, cancel, view registrations |
| RegistrationService | Handle capacity checks, waitlists |
| QR Code | Generate QR codes for event check-in (optional) |

### Module 6: Calendar System
**Purpose:** Visual calendar view of events

| Component | Description |
|-----------|-------------|
| CalendarController | Serve calendar data |
| FullCalendar.js | JavaScript calendar library integration |
| Filter Options | Filter by category, venue, date range |
| Export | Export to iCal/Google Calendar (optional) |

### Module 7: Notification System
**Purpose:** Keep users informed about events (in-app only)

| Component | Description |
|-----------|-------------|
| Notification Model | Store in-app notifications |
| NotificationController | Mark read, list notifications |
| Event Reminders | Scheduled reminders before events |

### Module 8: Reports & Analytics
**Purpose:** Generate insights and reports

| Component | Description |
|-----------|-------------|
| ReportController | Generate various reports |
| Event Statistics | Attendance, registration trends by category |
| User Activity | User engagement metrics |
| Export Reports | PDF/Excel export functionality |

---

## 4. Database Schema

```mermaid
erDiagram
    USERS ||--o{ REGISTRATIONS : has
    USERS ||--o{ EVENTS : creates
    USERS ||--o{ NOTIFICATIONS : receives
    USERS }o--|| ROLES : belongs_to
    
    EVENTS ||--o{ REGISTRATIONS : has
    EVENTS }o--|| VENUES : held_at
    EVENTS }o--|| USERS : organized_by
    EVENTS }o--|| CATEGORIES : belongs_to
    
    VENUES ||--o{ EVENTS : hosts
    CATEGORIES ||--o{ EVENTS : contains
    
    ROLES {
        bigint id PK
        string name
        string slug
        timestamp created_at
        timestamp updated_at
    }
    
    USERS {
        bigint id PK
        string name
        string email
        timestamp email_verified_at
        string password
        bigint role_id FK
        string phone
        string department
        timestamp created_at
        timestamp updated_at
    }
    
    CATEGORIES {
        bigint id PK
        string name
        string slug
        string color
        text description
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }
    
    VENUES {
        bigint id PK
        string name
        string building
        string room_number
        integer capacity
        text facilities
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }
    
    EVENTS {
        bigint id PK
        string title
        text description
        datetime start_datetime
        datetime end_datetime
        bigint venue_id FK
        bigint category_id FK
        bigint organizer_id FK
        integer max_capacity
        string status
        string banner_image
        timestamp created_at
        timestamp updated_at
    }
    
    REGISTRATIONS {
        bigint id PK
        bigint user_id FK
        bigint event_id FK
        string status
        string qr_code
        timestamp registered_at
        timestamp cancelled_at
    }
    
    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        string title
        text message
        string type
        boolean is_read
        timestamp created_at
    }
```

---

## 5. Recommended Build Order

### Phase 1: Foundation
1. **Project Setup**
   - Create new Laravel 10 project
   - Configure database connection
   - Install Laravel Breeze for authentication
   - Set up basic layouts and assets

2. **Authentication & Authorization**
   - Run Breeze installation
   - Create Role model and migration
   - Add role_id to users table
   - Create RoleSeeder with default roles
   - Implement CheckRole middleware
   - Create role-based dashboard redirects

### Phase 2: Core Modules
3. **Category Management**
   - Create Category model and migration
   - Build CategoryController with CRUD
   - Create CategorySeeder with default categories
   - Add category selection to event forms

4. **Venue Management**
   - Create Venue model and migration
   - Build VenueController with CRUD
   - Create venue views (admin only)
   - Add venue listing API for dropdowns

5. **Event Management**
   - Create Event model and migration with category_id
   - Build EventController with CRUD
   - Create EventService for business logic
   - Build event views (index, show, create, edit)
   - Implement EventPolicy for authorization
   - Add event status management
   - Add category filtering on event listing

### Phase 3: User Features
6. **Registration System**
   - Create Registration model and migration
   - Build RegistrationController
   - Create RegistrationService
   - Implement registration capacity checks
   - Build my-registrations view for users

7. **Calendar System**
   - Install FullCalendar.js
   - Create CalendarController
   - Build calendar view with filtering by category
   - Add event click to show details

### Phase 4: Enhanced Features
8. **Notification System**
   - Create Notification model and migration
   - Build NotificationController
   - Create notification views
   - Implement notification badge in layout
   - Set up scheduled event reminders

9. **Reports & Analytics**
   - Create ReportController
   - Build event statistics report by category
   - Build registration trends report
   - Add export functionality (CSV/PDF)

### Phase 5: Polish & Testing
9. **Testing**
   - Write Feature tests for each module
   - Write Unit tests for services
   - Test authorization policies

10. **Final Polish**
    - UI/UX improvements
    - Performance optimization
    - Documentation

---

## 6. Module Dependency Diagram

```mermaid
flowchart TD
    A[Authentication & Authorization] --> B[User Management]
    A --> C[Category Management]
    A --> D[Venue Management]
    A --> E[Event Management]
    
    C --> E
    D --> E
    E --> F[Registration System]
    E --> G[Calendar System]
    
    F --> H[Notification System]
    E --> H
    
    F --> I[Reports & Analytics]
    E --> I
    H --> I
    
    subgraph Phase 1
        A
        B
    end
    
    subgraph Phase 2
        C
        D
        E
    end
    
    subgraph Phase 3
        F
        G
    end
    
    subgraph Phase 4
        H
        I
    end
```

---

## 7. Key Design Decisions

### Authentication
- Use **Laravel Breeze** for simple, clean authentication
- Blade views for server-side rendering
- Role-based access using middleware and policies

### Authorization Strategy
- **Middleware:** Protect routes by role (admin, organizer, etc.)
- **Policies:** Fine-grained authorization for model actions
- **Gates:** Complex authorization logic spanning multiple models

### Service Layer Pattern
- Keep controllers thin
- Business logic in Service classes
- Improves testability and maintainability

### Event Status Workflow
```
Draft → Published → [Cancelled | Completed]
```
- Only organizers/admins can change status
- Published events are visible to all users
- Cancelled events notify registered users

### Registration Flow
1. User clicks Register on event
2. System checks capacity
3. If available, create registration with pending/confirmed status
4. Send confirmation notification
5. User can cancel before event starts

---

## 8. API Routes Overview

| Method | URI | Action | Role |
|--------|-----|--------|------|
| GET | / | Welcome page | Public |
| GET | /dashboard | Role-based dashboard | Authenticated |
| GET | /events | List events with category filter | Public |
| GET | /events/{id} | Show event | Public |
| POST | /events | Create event | Organizer, Admin |
| PUT | /events/{id} | Update event | Organizer, Admin |
| DELETE | /events/{id} | Delete event | Organizer, Admin |
| POST | /registrations | Register for event | Authenticated |
| DELETE | /registrations/{id} | Cancel registration | Owner |
| GET | /calendar | Calendar view | Authenticated |
| GET | /admin/users | User management | Admin |
| GET | /admin/venues | Venue management | Admin |
| GET | /admin/categories | Category management | Admin |
| GET | /admin/reports | Reports | Admin |

---

## 9. Next Steps

1. **Review this plan** and provide feedback
2. **Approve the plan** to proceed with implementation
3. **Switch to Code mode** to begin Phase 1 implementation

---

## Confirmed Requirements

Based on our discussion, the following requirements are confirmed:

- ✅ **Laravel Breeze** for authentication with Blade templates
- ✅ **Event categories/tags** for better organization
- ❌ No multi-session events (single session per event)
- ❌ No payment integration (free events only)
- ✅ **In-app notifications only** (no email notifications)