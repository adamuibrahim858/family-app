<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Person;

class PersonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('persons.view');
    }

    public function view(User $user, Person $person): bool
    {
        return $user->hasPermission('persons.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('persons.create');
    }

    public function update(User $user, Person $person): bool
    {
        return $user->hasPermission('persons.update');
    }

    public function delete(User $user, Person $person): bool
    {
        return $user->hasPermission('persons.delete');
    }

    public function restore(User $user, Person $person): bool
    {
        return $user->hasPermission('persons.restore');
    }

    public function forceDelete(User $user, Person $person): bool
    {
        return $user->role === 'super_admin';
    }
}
