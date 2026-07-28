<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use App\Http\Requests\StoreProduitRequest;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with('categorie');

        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%' . $request->recherche . '%');
        }

        $tri = $request->get('tri', 'nom');
        $direction = $request->get('direction', 'asc');

        $colonnesAutorisees = ['nom', 'prix', 'stock', 'created_at'];
        if (!in_array($tri, $colonnesAutorisees)) {
            $tri = 'nom';
        }

        $produits = $query->orderBy($tri, $direction)->paginate(10)->withQueryString();

        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        $this->authorize('create', Produit::class);

        $categories = Categorie::orderBy('nom')->get();

        return view('produits.create', compact('categories'));
    }

    public function store(StoreProduitRequest $request)
    {
        Produit::create($request->validated());

        return redirect()->route('produits.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(Produit $produit)
    {
        $produit->load(['categorie', 'achats.acheteur']);

        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        $this->authorize('update', $produit);

        $categories = Categorie::orderBy('nom')->get();

        return view('produits.edit', compact('produit', 'categories'));
    }

    public function update(StoreProduitRequest $request, Produit $produit)
    {
        $produit->update($request->validated());

        return redirect()->route('produits.index')
            ->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Produit $produit)
    {
        $this->authorize('delete', $produit);

        if ($produit->achats()->exists()) {
            return redirect()->route('produits.index')
                ->with('error', 'Impossible de supprimer : ce produit a des achats enregistrés.');
        }

        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}