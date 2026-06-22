<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any users.
     */
    public function viewAny(User $user): bool
    {
        // Only admin can view all users
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the user.
     */
    public function view(User $user, User $model): bool
    {
        // Admin can view any user
        if ($user->isAdmin()) {
            return true;
        }

        // Users can view their own profile
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can create users.
     */
    public function create(User $user): bool
    {
        // Only admin can create users manually
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the user.
     */
    public function update(User $user, User $model): bool
    {
        // Admin can update any user
        if ($user->isAdmin()) {
            return true;
        }

        // Users can update their own profile
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the user.
     */
    public function delete(User $user, User $model): bool
    {
        // Only admin can delete users
        if (!$user->isAdmin()) {
            return false;
        }

        // Admin cannot delete themselves
        return $user->id !== $model->id;
    }

    /**
     * Determine whether the user can restore the user.
     */
    public function restore(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the user.
     */
    public function forceDelete(User $user, User $model): bool
    {
        // Only admin can force delete
        if (!$user->isAdmin()) {
            return false;
        }

        // Admin cannot force delete themselves
        return $user->id !== $model->id;
    }

    /**
     * Determine whether the user can activate/deactivate the user.
     */
    public function toggleActive(User $user, User $model): bool
    {
        // Only admin can toggle active status
        if (!$user->isAdmin()) {
            return false;
        }

        // Admin cannot deactivate themselves
        return $user->id !== $model->id;
    }

    /**
     * Determine whether the user can change the role of another user.
     */
    public function changeRole(User $user, User $model): bool
    {
        // Only admin can change roles
        if (!$user->isAdmin()) {
            return false;
        }

        // Admin cannot change their own role
        return $user->id !== $model->id;
    }
}
