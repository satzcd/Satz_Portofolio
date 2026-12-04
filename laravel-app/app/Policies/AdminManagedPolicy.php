<?php

namespace App\Policies;

use App\Models\User;

class AdminManagedPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_admin ? true : false;
    }

    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user): bool
    {
        return $user->is_admin;
    }
}
