<?php

namespace App\Http\Controllers;

use App\Models\Acheteur;
use App\Models\Produit;
use App\Models\Achat;
use App\Http\Requests\StoreAchatRequest;

class AchatController extends Controller
{
    public function store(StoreAchatRequest $request, Acheteur $acheteur)
    {
        $produit = Produit::findOrFail($request->produit_id);

        if ($produit->stock < $request->quantite) {
            return back()
                ->withErrors(['quantite' => "Stock insuffisant. Il ne reste que {$produit->stock} unité(s) de {$produit->nom}."])
                ->withInput();
        }

        Achat::create([
            'acheteur_id' => $acheteur->id,
            'produit_id' => $produit->id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $produit->prix,
            'date_achat' => $request->date_achat,
        ]);

        $produit->decrement('stock', $request->quantite);

        return redirect()->route('acheteurs.show', $acheteur)
            ->with('success', "Achat enregistré : {$request->quantite} x {$produit->nom}.");
    }
}