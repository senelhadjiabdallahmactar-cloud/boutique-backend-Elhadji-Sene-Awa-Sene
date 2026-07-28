<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Acheteur;

class AcheteurPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['employe', 'gestionnaire', 'admin']);
    }

    public function view(User $user, Acheteur $acheteur): bool
    {
        return in_array($user->role, ['employe', 'gestionnaire', 'admin']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function update(User $user, Acheteur $acheteur): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function delete(User $user, Acheteur $acheteur): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function enregistrerAchat(User $user, Acheteur $acheteur): bool
    {
        return in_array($user->role, ['employe', 'gestionnaire', 'admin']);
    }
}