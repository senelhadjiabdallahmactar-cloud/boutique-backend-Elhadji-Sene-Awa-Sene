<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Categorie;

class CategoriePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['employe', 'gestionnaire', 'admin']);
    }

    public function view(User $user, Categorie $categorie): bool
    {
        return in_array($user->role, ['employe', 'gestionnaire', 'admin']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function update(User $user, Categorie $categorie): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function delete(User $user, Categorie $categorie): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }
}