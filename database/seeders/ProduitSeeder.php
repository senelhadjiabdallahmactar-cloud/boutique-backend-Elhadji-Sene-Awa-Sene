<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    public function run(): void
    {
        $alimentation = Categorie::where('nom', 'Alimentation')->first();
        $boissons = Categorie::where('nom', 'Boissons')->first();

        Produit::create([
            'nom' => 'Riz 25kg',
            'prix' => 15000,
            'stock' => 50,
            'description' => 'Sac de riz parfumé, 25 kilogrammes.',
            'categorie_id' => $alimentation->id,
        ]);

        Produit::create([
            'nom' => 'Coca-Cola 1.5L',
            'prix' => 1000,
            'stock' => 100,
            'description' => 'Bouteille de Coca-Cola, 1.5 litre.',
            'categorie_id' => $boissons->id,
        ]);
    }
}