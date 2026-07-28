@extends('layouts.app')

@section('title', $produit->nom)

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $produit->nom }}</h1>

        <div class="flex gap-3">
            @can('update', $produit)
                <a href="{{ route('produits.edit', $produit) }}"
                   class="text-sm text-blue-600 hover:underline">
                    Modifier
                </a>
            @endcan

            <a href="{{ route('produits.index') }}" class="text-sm text-gray-600 hover:underline">
                ← Retour au catalogue
            </a>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6 grid grid-cols-2 gap-4">
        <div>
            <p class="text-sm text-gray-500">Catégorie</p>
            <p class="font-medium">{{ $produit->categorie->nom }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Prix</p>
            <p class="font-medium">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Stock</p>
            <p class="font-medium">{{ $produit->stock }}</p>
        </div>
        <div class="col-span-2">
            <p class="text-sm text-gray-500">Description</p>
            <p class="text-gray-700">{{ $produit->description ?? 'Aucune description.' }}</p>
        </div>
    </div>

    <h2 class="text-lg font-semibold mb-3">Acheteurs de ce produit</h2>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">Acheteur</th>
                    <th class="px-4 py-3">Quantité</th>
                    <th class="px-4 py-3">Prix unitaire payé</th>
                    <th class="px-4 py-3">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produit->achats as $achat)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">{{ $achat->acheteur->nom }}</td>
                        <td class="px-4 py-3">{{ $achat->quantite }}</td>
                        <td class="px-4 py-3">{{ number_format($achat->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3">{{ $achat->date_achat->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                            Ce produit n'a pas encore été acheté.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection