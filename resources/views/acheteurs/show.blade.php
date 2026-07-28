@extends('layouts.app')

@section('title', $acheteur->nom)

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $acheteur->nom }}</h1>

        <div class="flex gap-3">
            @can('update', $acheteur)
                <a href="{{ route('acheteurs.edit', $acheteur) }}"
                   class="text-sm text-blue-600 hover:underline">
                    Modifier
                </a>
            @endcan

            <a href="{{ route('acheteurs.index') }}" class="text-sm text-gray-600 hover:underline">
                ← Retour à la liste
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow mb-6 grid grid-cols-2 gap-4">
        <div>
            <p class="text-sm text-gray-500">Email</p>
            <p class="font-medium">{{ $acheteur->email }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Téléphone</p>
            <p class="font-medium">{{ $acheteur->telephone ?? '—' }}</p>
        </div>
    </div>

    @can('enregistrerAchat', $acheteur)
        <div class="bg-white p-6 rounded shadow mb-6">
            <h2 class="text-lg font-semibold mb-4">Enregistrer un achat</h2>

            <form method="POST" action="{{ route('achats.store', $acheteur) }}" class="flex gap-3 items-end flex-wrap">
                @csrf

                <div>
                    <label for="produit_id" class="block text-sm font-medium mb-1">Produit</label>
                    <select name="produit_id" id="produit_id" class="border border-gray-300 rounded px-3 py-2" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($produits as $produit)
                            <option value="{{ $produit->id }}">
                                {{ $produit->nom }} ({{ number_format($produit->prix, 0, ',', ' ') }} FCFA — stock : {{ $produit->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quantite" class="block text-sm font-medium mb-1">Quantité</label>
                    <input type="number" min="1" name="quantite" id="quantite"
                           class="border border-gray-300 rounded px-3 py-2 w-24" required>
                </div>

                <div>
                    <label for="date_achat" class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" name="date_achat" id="date_achat" value="{{ date('Y-m-d') }}"
                           class="border border-gray-300 rounded px-3 py-2" required>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Enregistrer l'achat
                </button>
            </form>
        </div>
    @endcan

    <h2 class="text-lg font-semibold mb-3">Historique des achats</h2>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">Produit</th>
                    <th class="px-4 py-3">Quantité</th>
                    <th class="px-4 py-3">Prix unitaire</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($acheteur->achats as $achat)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">{{ $achat->produit->nom }}</td>
                        <td class="px-4 py-3">{{ $achat->quantite }}</td>
                        <td class="px-4 py-3">{{ number_format($achat->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3 font-medium">{{ number_format($achat->total, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3">{{ $achat->date_achat->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Aucun achat enregistré pour cet acheteur.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection