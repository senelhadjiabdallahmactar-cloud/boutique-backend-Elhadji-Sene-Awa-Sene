@extends('layouts.app')

@section('title', $categorie->nom)

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $categorie->nom }}</h1>

        <div class="flex gap-3">
            @can('update', $categorie)
                <a href="{{ route('categories.edit', $categorie) }}"
                   class="text-sm text-blue-600 hover:underline">
                    Modifier
                </a>
            @endcan

            <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline">
                ← Retour à la liste
            </a>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6">
        <p class="text-gray-600">{{ $categorie->description ?? 'Aucune description.' }}</p>
    </div>

    <h2 class="text-lg font-semibold mb-3">Produits de cette catégorie</h2>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Prix</th>
                    <th class="px-4 py-3">Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorie->produits as $produit)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">{{ $produit->nom }}</td>
                        <td class="px-4 py-3">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3">{{ $produit->stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                            Aucun produit dans cette catégorie.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection