<?php

namespace App\Policies;

use App\Models\Biodata;
use App\Models\User;

class BiodataPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Biodata $biodata): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return ! $user->biodata()->exists();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Biodata $biodata): bool
    {
        return $biodata->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Biodata $biodata): bool
    {
        return $biodata->user_id === $user->id;
    }
}
