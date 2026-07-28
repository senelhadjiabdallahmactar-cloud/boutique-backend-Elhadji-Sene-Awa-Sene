@extends('layouts.app')

@section('title', 'Modifier le produit')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier le produit</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('produits.update', $produit) }}" class="bg-white p-6 rounded shadow max-w-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nom" class="block text-sm font-medium mb-1">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $produit->nom) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required autofocus>
        </div>

        <div class="mb-4">
            <label for="categorie_id" class="block text-sm font-medium mb-1">Catégorie</label>
            <select name="categorie_id" id="categorie_id"
                    class="w-full border border-gray-300 rounded px-3 py-2" required>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}"
                        {{ old('categorie_id', $produit->categorie_id) == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="prix" class="block text-sm font-medium mb-1">Prix (FCFA)</label>
            <input type="number" step="0.01" min="0" name="prix" id="prix" value="{{ old('prix', $produit->prix) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="stock" class="block text-sm font-medium mb-1">Stock</label>
            <input type="number" min="0" name="stock" id="stock" value="{{ old('stock', $produit->stock) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" id="description" rows="3"
                      class="w-full border border-gray-300 rounded px-3 py-2">{{ old('description', $produit->description) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Enregistrer
            </button>
            <a href="{{ route('produits.index') }}" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
                Annuler
            </a>
        </div>
    </form>
@endsection