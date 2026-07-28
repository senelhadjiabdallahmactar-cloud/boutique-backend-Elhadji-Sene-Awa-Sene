<?php

namespace App\Http\Controllers;

use App\Models\Acheteur;
use App\Http\Requests\StoreAcheteurRequest;
use Illuminate\Http\Request;

class AcheteurController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Acheteur::class);

        $query = Acheteur::query();

        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%' . $request->recherche . '%');
        }

        $tri = $request->get('tri', 'nom');
        $direction = $request->get('direction', 'asc');

        $colonnesAutorisees = ['nom', 'email', 'created_at'];
        if (!in_array($tri, $colonnesAutorisees)) {
            $tri = 'nom';
        }

        $acheteurs = $query->orderBy($tri, $direction)->paginate(10)->withQueryString();

        return view('acheteurs.index', compact('acheteurs'));
    }

    public function create()
    {
        $this->authorize('create', Acheteur::class);

        return view('acheteurs.create');
    }

    public function store(StoreAcheteurRequest $request)
    {
        Acheteur::create($request->validated());

        return redirect()->route('acheteurs.index')
            ->with('success', 'Acheteur créé avec succès.');
    }

    public function show(Acheteur $acheteur)
    {
    $this->authorize('view', $acheteur);

    $acheteur->load('achats.produit');

    $produits = \App\Models\Produit::orderBy('nom')->get();

    return view('acheteurs.show', compact('acheteur', 'produits'));
    }

    public function edit(Acheteur $acheteur)
    {
        $this->authorize('update', $acheteur);

        return view('acheteurs.edit', compact('acheteur'));
    }

    public function update(StoreAcheteurRequest $request, Acheteur $acheteur)
    {
        $acheteur->update($request->validated());

        return redirect()->route('acheteurs.index')
            ->with('success', 'Acheteur modifié avec succès.');
    }

    public function destroy(Acheteur $acheteur)
    {
        $this->authorize('delete', $acheteur);

        if ($acheteur->achats()->exists()) {
            return redirect()->route('acheteurs.index')
                ->with('error', 'Impossible de supprimer : cet acheteur a des achats enregistrés.');
        }

        $acheteur->delete();

        return redirect()->route('acheteurs.index')
            ->with('success', 'Acheteur supprimé avec succès.');
    }
}