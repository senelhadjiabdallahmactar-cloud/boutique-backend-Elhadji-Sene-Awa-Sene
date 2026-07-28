<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        Categorie::create([
            'nom' => 'Alimentation',
            'description' => 'Produits alimentaires de base : riz, huile, sucre, etc.',
        ]);

        Categorie::create([
            'nom' => 'Boissons',
            'description' => 'Boissons gazeuses, jus, eau minérale.',
        ]);
    }
}