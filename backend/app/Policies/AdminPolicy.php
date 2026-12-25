<?php

namespace App\Policies;

use App\Models\User;


class AdminPolicy
{
    public function accessAdmin(User $user): bool
    {
        return $user->is_admin;
    }

    public function accessSuperAdmin(User $user): bool
    {
        return $user->is_principal_admin;
    }
}

