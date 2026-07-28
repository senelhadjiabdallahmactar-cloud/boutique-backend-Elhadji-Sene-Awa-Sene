<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Produit;

class ProduitPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Produit $produit): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function update(User $user, Produit $produit): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    public function delete(User $user, Produit $produit): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }
}