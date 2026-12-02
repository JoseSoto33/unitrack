<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $record): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $record): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     * Administrators cannot delete themselves (lockout) nor users who created
     * catalog entries, because those foreign keys restrict deletion.
     */
    public function delete(User $user, User $record): bool
    {
        return $user->isAdmin()
            && ! $user->is($record)
            && $record->createdUniversities()->doesntExist()
            && $record->createdCareers()->doesntExist();
    }
}
