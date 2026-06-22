# VUCEMS Database Schema Plan

## Overview

This document outlines the complete database schema for the Virtual University Campus Event Management System (VUCEMS). The schema is designed to support:

- **4 User Roles:** Student, Faculty, Event Organizer, Admin
- **Event Management:** CRUD operations with categories and venues
- **Registration System:** Event registration with capacity management
- **Notifications:** In-app notification system
- **Reporting:** Analytics and statistics

---

## Tables Overview

| # | Table Name | Description |
|---|------------|-------------|
| 1 | `users` | User accounts with role-based access |
| 2 | `roles` | User role definitions |
| 3 | `categories` | Event categories/tags |
| 4 | `venues` | Event locations/facilities |
| 5 | `events` | Event information |
| 6 | `registrations` | User event registrations |
| 7 | `notifications` | In-app notifications |
| 8 | `password_reset_tokens` | Password reset tokens (Laravel default) |
| 9 | `sessions` | User sessions (Laravel default) |
| 10 | `cache` | Application cache (Laravel default) |
| 11 | `jobs` | Queue jobs (Laravel default) |

---

## Detailed Table Definitions

### Table 1: `roles`

Stores the available user roles in the system.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `name` | VARCHAR(50) | NOT NULL, UNIQUE | Display name (e.g., "Student", "Admin") |
| `slug` | VARCHAR(50) | NOT NULL, UNIQUE | URL-friendly identifier (e.g., "student", "admin") |
| `description` | TEXT | NULLABLE | Role description |
| `permissions` | JSON | NULLABLE | JSON object with permissions |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |

**Default Roles:**
- `admin` - Full system access
- `organizer` - Event management access
- `faculty` - Faculty member with event creation
- `student` - Basic student access

---

### Table 2: `users`

Stores user account information.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `name` | VARCHAR(255) | NOT NULL | Full name |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | Email address |
| `email_verified_at` | TIMESTAMP | NULLABLE | Email verification timestamp |
| `password` | VARCHAR(255) | NOT NULL | Hashed password |
| `role_id` | BIGINT UNSIGNED | FOREIGN KEY, DEFAULT 4 | Reference to roles table |
| `student_id` | VARCHAR(20) | NULLABLE, UNIQUE | University student ID |
| `phone` | VARCHAR(20) | NULLABLE | Phone number |
| `department` | VARCHAR(100) | NULLABLE | Department/Faculty name |
| `avatar` | VARCHAR(255) | NULLABLE | Profile image path |
| `bio` | TEXT | NULLABLE | User biography |
| `is_active` | BOOLEAN | DEFAULT TRUE | Account active status |
| `remember_token` | VARCHAR(100) | NULLABLE | Remember me token |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |

**Foreign Keys:**
- `role_id` → `roles.id` ON DELETE SET DEFAULT

**Indexes:**
- `idx_users_email` on `email`
- `idx_users_role_id` on `role_id`
- `idx_users_student_id` on `student_id`

---

### Table 3: `categories`

Stores event categories for organization and filtering.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `name` | VARCHAR(100) | NOT NULL | Category name |
| `slug` | VARCHAR(100) | NOT NULL, UNIQUE | URL-friendly identifier |
| `color` | VARCHAR(7) | DEFAULT '#4e73df' | Hex color code for UI |
| `icon` | VARCHAR(50) | NULLABLE | Font Awesome icon class |
| `description` | TEXT | NULLABLE | Category description |
| `is_active` | BOOLEAN | DEFAULT TRUE | Active status |
| `sort_order` | INT UNSIGNED | DEFAULT 0 | Display order |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |

**Default Categories:**
- Academic Events (blue)
- Workshops (green)
- Seminars (purple)
- Cultural Events (orange)
- Sports Events (red)
- Career Fairs (teal)
- Student Activities (pink)

**Indexes:**
- `idx_categories_slug` on `slug`
- `idx_categories_is_active` on `is_active`

---

### Table 4: `venues`

Stores event venue/location information.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `name` | VARCHAR(255) | NOT NULL | Venue name |
| `building` | VARCHAR(100) | NULLABLE | Building name |
| `room_number` | VARCHAR(50) | NULLABLE | Room/hall number |
| `floor` | VARCHAR(20) | NULLABLE | Floor number |
| `capacity` | INT UNSIGNED | NOT NULL, DEFAULT 50 | Maximum capacity |
| `facilities` | JSON | NULLABLE | Available facilities (projector, AC, etc.) |
| `description` | TEXT | NULLABLE | Venue description |
| `image` | VARCHAR(255) | NULLABLE | Venue image path |
| `is_available` | BOOLEAN | DEFAULT TRUE | Available for booking |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |

**Indexes:**
- `idx_venues_is_available` on `is_available`
- `idx_venues_capacity` on `capacity`

---

### Table 5: `events`

Stores event information.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `title` | VARCHAR(255) | NOT NULL | Event title |
| `slug` | VARCHAR(255) | NOT NULL, UNIQUE | URL-friendly identifier |
| `description` | TEXT | NULLABLE | Event description |
| `category_id` | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to categories |
| `venue_id` | BIGINT UNSIGNED | FOREIGN KEY, NULLABLE | Reference to venues |
| `organizer_id` | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to users (creator) |
| `start_datetime` | DATETIME | NOT NULL | Event start date and time |
| `end_datetime` | DATETIME | NOT NULL | Event end date and time |
| `registration_deadline` | DATETIME | NULLABLE | Last date to register |
| `max_capacity` | INT UNSIGNED | NOT NULL, DEFAULT 100 | Maximum registrations |
| `current_registrations` | INT UNSIGNED | DEFAULT 0 | Current registration count |
| `is_free` | BOOLEAN | DEFAULT TRUE | Free or paid event |
| `price` | DECIMAL(10,2) | NULLABLE | Event price (if paid) |
| `banner_image` | VARCHAR(255) | NULLABLE | Event banner image path |
| `status` | ENUM | DEFAULT 'draft' | draft, published, cancelled, completed |
| `is_public` | BOOLEAN | DEFAULT TRUE | Public or private event |
| `requires_approval` | BOOLEAN | DEFAULT FALSE | Registration needs approval |
| `contact_email` | VARCHAR(255) | NULLABLE | Contact email for event |
| `contact_phone` | VARCHAR(20) | NULLABLE | Contact phone for event |
| `tags` | JSON | NULLABLE | Additional tags for search |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |
| `deleted_at` | TIMESTAMP | NULLABLE | Soft delete timestamp |

**Foreign Keys:**
- `category_id` → `categories.id` ON DELETE RESTRICT
- `venue_id` → `venues.id` ON DELETE SET NULL
- `organizer_id` → `users.id` ON DELETE CASCADE

**Indexes:**
- `idx_events_slug` on `slug`
- `idx_events_category_id` on `category_id`
- `idx_events_venue_id` on `venue_id`
- `idx_events_organizer_id` on `organizer_id`
- `idx_events_status` on `status`
- `idx_events_start_datetime` on `start_datetime`
- `idx_events_deleted_at` on `deleted_at`

**Status Values:**
- `draft` - Event is being prepared, not visible publicly
- `published` - Event is live and accepting registrations
- `cancelled` - Event has been cancelled
- `completed` - Event has ended

---

### Table 6: `registrations`

Stores user event registrations.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `user_id` | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to users |
| `event_id` | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to events |
| `status` | ENUM | DEFAULT 'registered' | registered, cancelled, attended, absent |
| `ticket_code` | VARCHAR(20) | NULLABLE, UNIQUE | Unique ticket/QR code |
| `registered_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Registration timestamp |
| `cancelled_at` | TIMESTAMP | NULLABLE | Cancellation timestamp |
| `attended_at` | TIMESTAMP | NULLABLE | Check-in timestamp |
| `notes` | TEXT | NULLABLE | Additional notes |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |

**Foreign Keys:**
- `user_id` → `users.id` ON DELETE CASCADE
- `event_id` → `events.id` ON DELETE CASCADE

**Unique Constraints:**
- `unique_user_event` on (`user_id`, `event_id`) - One registration per user per event

**Indexes:**
- `idx_registrations_user_id` on `user_id`
- `idx_registrations_event_id` on `event_id`
- `idx_registrations_status` on `status`
- `idx_registrations_ticket_code` on `ticket_code`

**Status Values:**
- `registered` - User is registered for the event
- `cancelled` - Registration was cancelled
- `attended` - User checked in at the event
- `absent` - User did not attend

---

### Table 7: `notifications`

Stores in-app notifications for users.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `user_id` | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to users |
| `type` | VARCHAR(50) | NOT NULL | Notification type |
| `title` | VARCHAR(255) | NOT NULL | Notification title |
| `message` | TEXT | NOT NULL | Notification message |
| `data` | JSON | NULLABLE | Additional data (event_id, etc.) |
| `is_read` | BOOLEAN | DEFAULT FALSE | Read status |
| `read_at` | TIMESTAMP | NULLABLE | Read timestamp |
| `action_url` | VARCHAR(255) | NULLABLE | URL for action button |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record update timestamp |

**Foreign Keys:**
- `user_id` → `users.id` ON DELETE CASCADE

**Indexes:**
- `idx_notifications_user_id` on `user_id`
- `idx_notifications_is_read` on `is_read`
- `idx_notifications_type` on `type`

**Notification Types:**
- `event_created` - New event created
- `event_updated` - Event details updated
- `event_cancelled` - Event cancelled
- `event_reminder` - Event reminder before start
- `registration_confirmed` - Registration confirmed
- `registration_cancelled` - Registration cancelled
- `registration_reminder` - Reminder for registered event

---

## Entity Relationship Diagram

```mermaid
erDiagram
    ROLES ||--o{ USERS : has
    USERS ||--o{ EVENTS : organizes
    USERS ||--o{ REGISTRATIONS : makes
    USERS ||--o{ NOTIFICATIONS : receives
    
    CATEGORIES ||--o{ EVENTS : contains
    VENUES ||--o{ EVENTS : hosts
    EVENTS ||--o{ REGISTRATIONS : has
    
    ROLES {
        bigint id PK
        varchar name
        varchar slug
        text description
        json permissions
        timestamp created_at
        timestamp updated_at
    }
    
    USERS {
        bigint id PK
        varchar name
        varchar email
        timestamp email_verified_at
        varchar password
        bigint role_id FK
        varchar student_id
        varchar phone
        varchar department
        varchar avatar
        text bio
        boolean is_active
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }
    
    CATEGORIES {
        bigint id PK
        varchar name
        varchar slug
        varchar color
        varchar icon
        text description
        boolean is_active
        int sort_order
        timestamp created_at
        timestamp updated_at
    }
    
    VENUES {
        bigint id PK
        varchar name
        varchar building
        varchar room_number
        varchar floor
        int capacity
        json facilities
        text description
        varchar image
        boolean is_available
        timestamp created_at
        timestamp updated_at
    }
    
    EVENTS {
        bigint id PK
        varchar title
        varchar slug
        text description
        bigint category_id FK
        bigint venue_id FK
        bigint organizer_id FK
        datetime start_datetime
        datetime end_datetime
        datetime registration_deadline
        int max_capacity
        int current_registrations
        boolean is_free
        decimal price
        varchar banner_image
        enum status
        boolean is_public
        boolean requires_approval
        varchar contact_email
        varchar contact_phone
        json tags
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }
    
    REGISTRATIONS {
        bigint id PK
        bigint user_id FK
        bigint event_id FK
        enum status
        varchar ticket_code
        timestamp registered_at
        timestamp cancelled_at
        timestamp attended_at
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        varchar type
        varchar title
        text message
        json data
        boolean is_read
        timestamp read_at
        varchar action_url
        timestamp created_at
        timestamp updated_at
    }
```

---

## Relationship Summary

### One-to-Many Relationships

| Parent Table | Child Table | Relationship | Description |
|--------------|-------------|--------------|-------------|
| `roles` | `users` | One role has many users | Each user has one role |
| `users` | `events` | One organizer has many events | Events created by user |
| `categories` | `events` | One category has many events | Events belong to category |
| `venues` | `events` | One venue hosts many events | Events held at venue |
| `users` | `registrations` | One user has many registrations | User registrations |
| `events` | `registrations` | One event has many registrations | Event registrations |
| `users` | `notifications` | One user has many notifications | User notifications |

### Foreign Key Constraints

| Table | Column | References | On Delete |
|-------|--------|------------|-----------|
| `users` | `role_id` | `roles.id` | SET DEFAULT |
| `events` | `category_id` | `categories.id` | RESTRICT |
| `events` | `venue_id` | `venues.id` | SET NULL |
| `events` | `organizer_id` | `users.id` | CASCADE |
| `registrations` | `user_id` | `users.id` | CASCADE |
| `registrations` | `event_id` | `events.id` | CASCADE |
| `notifications` | `user_id` | `users.id` | CASCADE |

---

## Indexes Strategy

### Primary Indexes
- All tables have auto-incrementing `id` as primary key

### Unique Indexes
- `users.email` - For login and duplicate prevention
- `users.student_id` - For student identification
- `roles.name`, `roles.slug` - For role lookup
- `categories.slug` - For category URL routing
- `events.slug` - For event URL routing
- `registrations.ticket_code` - For ticket validation

### Performance Indexes
- Foreign key columns for JOIN operations
- Status columns for filtering
- Date columns for sorting and filtering
- `is_active`, `is_available` flags for filtering

---

## Data Integrity Rules

### Business Rules to Enforce

1. **User Registration**
   - One user can only register once per event
   - Registration count cannot exceed max_capacity
   - Cannot register for past events
   - Cannot register after registration_deadline

2. **Event Management**
   - End datetime must be after start datetime
   - Cannot delete events with registrations (soft delete only)
   - Status transitions: draft → published → cancelled/completed

3. **Venue Management**
   - Check for scheduling conflicts before event creation
   - Capacity validation during registration

4. **Notifications**
   - Auto-create notifications for relevant events
   - Clean up old read notifications (scheduled task)

---

## Migration Order

1. `create_roles_table` - No dependencies
2. `create_users_table` - Depends on roles
3. `create_categories_table` - No dependencies
4. `create_venues_table` - No dependencies
5. `create_events_table` - Depends on users, categories, venues
6. `create_registrations_table` - Depends on users, events
7. `create_notifications_table` - Depends on users

---

## Seed Data

### Roles (4 records)
| id | name | slug | description |
|----|------|------|-------------|
| 1 | Admin | admin | Full system administrator |
| 2 | Event Organizer | organizer | Can create and manage events |
| 3 | Faculty | faculty | Faculty member with event creation |
| 4 | Student | student | Basic student access |

### Categories (7 records)
| id | name | slug | color | icon |
|----|------|------|-------|------|
| 1 | Academic Events | academic | #4e73df | fa-graduation-cap |
| 2 | Workshops | workshops | #1cc88a | fa-tools |
| 3 | Seminars | seminars | #6f42c1 | fa-chalkboard-teacher |
| 4 | Cultural Events | cultural | #fd7e14 | fa-masks-theater |
| 5 | Sports Events | sports | #e74a3b | fa-futbol |
| 6 | Career Fairs | career | #20c997 | fa-briefcase |
| 7 | Student Activities | activities | #e83e8c | fa-users |

### Sample Venues (5 records)
| name | building | room_number | capacity |
|------|----------|-------------|----------|
| Main Auditorium | Main Building | A-101 | 500 |
| Conference Room A | Admin Block | CR-201 | 50 |
| Computer Lab 1 | IT Building | CL-101 | 40 |
| Sports Complex | Sports Block | SC-001 | 200 |
| Seminar Hall | Library Building | SH-001 | 100 |

---

## Questions for Clarification

Before proceeding with migration creation, please confirm:

1. **Event Pricing:** Should we keep the `price` and `is_free` columns for future paid events, or remove them entirely?

2. **Event Approval Workflow:** Do you want organizers to require admin approval before publishing events?

3. **Waitlist Feature:** Should we add a waitlist feature when events reach capacity?

4. **Recurring Events:** Do you need support for recurring events (same event on multiple dates)?

5. **Event Images:** Should we add a gallery table for multiple event images, or just keep the single banner_image?
