<?php

namespace App\Policies;

use App\Models\User;

class ChurchContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, mixed $content): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, mixed $content): bool
    {
        return $user->isSuperAdmin();
    }
}
