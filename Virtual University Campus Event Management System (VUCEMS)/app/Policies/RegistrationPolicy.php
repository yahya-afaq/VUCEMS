<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RegistrationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any registrations.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view their own registrations
        return true;
    }

    /**
     * Determine whether the user can view the registration.
     */
    public function view(User $user, Registration $registration): bool
    {
        // User can view their own registration
        if ($user->id === $registration->user_id) {
            return true;
        }

        // Admin can view any registration
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can view registrations for their events
        if ($user->isOrganizer()) {
            return $user->id === $registration->event->organizer_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create registrations.
     */
    public function create(User $user): bool
    {
        // Only students can register for events
        // Organizers and admins don't typically register
        return $user->isStudent() || $user->isOrganizer() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the registration.
     */
    public function update(User $user, Registration $registration): bool
    {
        // User can update their own registration (e.g., cancel)
        if ($user->id === $registration->user_id) {
            return true;
        }

        // Admin can update any registration
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the registration.
     */
    public function delete(User $user, Registration $registration): bool
    {
        // User can cancel their own registration
        if ($user->id === $registration->user_id) {
            return true;
        }

        // Admin can delete any registration
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can cancel the registration.
     */
    public function cancel(User $user, Registration $registration): bool
    {
        // Same as delete - user can cancel their own registration
        return $this->delete($user, $registration);
    }

    /**
     * Determine whether the user can view registrations for a specific event.
     * This is handled by EventPolicy@viewRegistrations
     */
    public function viewEventRegistrations(User $user, Registration $registration): bool
    {
        // Admin can view any event's registrations
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can view registrations for their own events
        if ($user->isOrganizer()) {
            return $user->id === $registration->event->organizer_id;
        }

        return false;
    }
}
