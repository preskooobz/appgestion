<?php

namespace App\Policies;

use App\Models\CV;
use App\Models\User;

class CVPolicy
{
    /**
     * Determine if the user can view the CV.
     */
    public function view(User $user, CV $cv): bool
    {
        return $user->id === $cv->user_id;
    }

    /**
     * Determine if the user can update the CV.
     */
    public function update(User $user, CV $cv): bool
    {
        return $user->id === $cv->user_id;
    }

    /**
     * Determine if the user can delete the CV.
     */
    public function delete(User $user, CV $cv): bool
    {
        return $user->id === $cv->user_id;
    }
}
