<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Marriage;

class MarriagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('marriages.view');
    }

    public function view(User $user, Marriage $marriage): bool
    {
        return $user->hasPermission('marriages.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('marriages.create');
    }

    public function update(User $user, Marriage $marriage): bool
    {
        return $user->hasPermission('marriages.update');
    }

    public function delete(User $user, Marriage $marriage): bool
    {
        return $user->hasPermission('marriages.delete');
    }
}
