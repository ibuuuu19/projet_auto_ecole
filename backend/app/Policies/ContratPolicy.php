<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Contrat;

class ContratPolicy
{
    public function view(User $user, Contrat $contrat): bool
    {
        return true;
    }

    public function update(User $user, Contrat $contrat): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Contrat $contrat): bool
    {
        return $user->role === 'admin';
    }

    public function download(User $user, Contrat $contrat): bool
    {
        return true; // admin + client
    }
}

