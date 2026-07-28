<?php

namespace Database\Seeders;

use App\Models\Acheteur;
use App\Models\Achat;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class AchatSeeder extends Seeder
{
    public function run(): void
    {
        $awa = Acheteur::where('email', 'awa.sene@example.com')->first();
        $riz = Produit::where('nom', 'Riz 25kg')->first();

        Achat::create([
            'acheteur_id' => $awa->id,
            'produit_id' => $riz->id,
            'quantite' => 2,
            'prix_unitaire' => $riz->prix,
            'date_achat' => now(),
        ]);
    }
}