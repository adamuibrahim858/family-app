<?php

namespace App\Policies;

use App\Models\User;
use App\Models\FamilyHistory;

class FamilyHistoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('histories.view') || $user->hasPermission('history.view');
    }

    public function view(User $user, FamilyHistory $history): bool
    {
        return $user->hasPermission('histories.view') || $user->hasPermission('history.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('histories.create') || $user->hasPermission('history.create');
    }

    public function update(User $user, FamilyHistory $history): bool
    {
        return $user->hasPermission('histories.edit') || $user->hasPermission('history.edit') || $user->hasPermission('histories.update');
    }

    public function delete(User $user, FamilyHistory $history): bool
    {
        return $user->hasPermission('histories.delete') || $user->hasPermission('history.delete');
    }
}
