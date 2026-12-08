<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;

class IdeaPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function view(User $user, Idea $idea): bool
    {
        return $user->is($idea->user);
    }

    /**
     * Determine whether the user can create the model.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }
}
