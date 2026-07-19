<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view the user list.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    /**
     * Determine whether the user can view another user.
     */
    public function view(User $user, User $targetUser): bool
    {
        return $user->can('users.view');
    }

    /**
     * Determine whether the user can create users.
     */
    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    /**
     * Determine whether the user can update another user.
     */
    public function update(User $user, User $targetUser): bool
    {
        if (! $user->can('users.update')) {
            return false;
        }

        /*
         * Prevent administrators from modifying a super administrator.
         * The super administrator may still modify their own account.
         */
        if (
            $targetUser->hasRole('super-admin')
            && ! $user->hasRole('super-admin')
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can delete another user.
     */
    public function delete(User $user, User $targetUser): bool
    {
        if (! $user->can('users.delete')) {
            return false;
        }

        // Users cannot delete themselves.
        if ($user->is($targetUser)) {
            return false;
        }

        // Only a super administrator can delete another super administrator.
        if (
            $targetUser->hasRole('super-admin')
            && ! $user->hasRole('super-admin')
        ) {
            return false;
        }

        return true;
    }

    public function restore(User $user, User $targetUser): bool
    {
        return false;
    }

    public function forceDelete(User $user, User $targetUser): bool
    {
        return false;
    }
}
