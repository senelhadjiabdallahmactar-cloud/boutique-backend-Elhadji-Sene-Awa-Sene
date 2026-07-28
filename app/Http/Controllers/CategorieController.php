<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Http\Requests\StoreCategorieRequest;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Categorie::class);

        $query = Categorie::query();

        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%' . $request->recherche . '%');
        }

        $tri = $request->get('tri', 'nom');
        $direction = $request->get('direction', 'asc');

        $colonnesAutorisees = ['nom', 'created_at'];
        if (!in_array($tri, $colonnesAutorisees)) {
            $tri = 'nom';
        }

        $categories = $query->orderBy($tri, $direction)->paginate(10)->withQueryString();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorize('create', Categorie::class);

        return view('categories.create');
    }

    public function store(StoreCategorieRequest $request)
    {
        Categorie::create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function show(Categorie $categorie)
    {
        $this->authorize('view', $categorie);

        $categorie->load('produits');

        return view('categories.show', compact('categorie'));
    }

    public function edit(Categorie $categorie)
    {
        $this->authorize('update', $categorie);

        return view('categories.edit', compact('categorie'));
    }

    public function update(StoreCategorieRequest $request, Categorie $categorie)
    {
        $categorie->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Categorie $categorie)
    {
        $this->authorize('delete', $categorie);

        if ($categorie->produits()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Impossible de supprimer : des produits sont rattachés à cette catégorie.');
        }

        $categorie->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}