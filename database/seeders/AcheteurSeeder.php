<?php

namespace Database\Seeders;

use App\Models\Acheteur;
use Illuminate\Database\Seeder;

class AcheteurSeeder extends Seeder
{
    public function run(): void
    {
        Acheteur::create([
            'nom' => 'Awa sene',
            'email' => 'awa.sene@example.com',
            'telephone' => '76 532 76 52',
        ]);
    }
}