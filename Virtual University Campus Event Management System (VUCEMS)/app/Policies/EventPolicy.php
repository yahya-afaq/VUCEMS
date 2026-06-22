<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any events.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view events
        return true;
    }

    /**
     * Determine whether the user can view the event.
     */
    public function view(User $user, Event $event): bool
    {
        // All authenticated users can view events
        return true;
    }

    /**
     * Determine whether the user can create events.
     */
    public function create(User $user): bool
    {
        // Only organizers and admins can create events
        return $user->isOrganizer() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the event.
     */
    public function update(User $user, Event $event): bool
    {
        // Admin can update any event
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can only update their own events
        if ($user->isOrganizer()) {
            return $user->id === $event->organizer_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the event.
     */
    public function delete(User $user, Event $event): bool
    {
        // Admin can delete any event
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can only delete their own events
        if ($user->isOrganizer()) {
            return $user->id === $event->organizer_id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the event.
     */
    public function restore(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the event.
     */
    public function forceDelete(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view registrations for the event.
     */
    public function viewRegistrations(User $user, Event $event): bool
    {
        // Admin can view registrations for any event
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can view registrations for their own events
        if ($user->isOrganizer()) {
            return $user->id === $event->organizer_id;
        }

        return false;
    }

    /**
     * Determine whether the user can manage the event (edit/delete).
     */
    public function manage(User $user, Event $event): bool
    {
        return $this->update($user, $event) || $this->delete($user, $event);
    }
}
