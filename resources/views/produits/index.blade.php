@extends('layouts.app')

@section('title', 'Produits')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Catalogue des produits</h1>

        @auth
            @can('create', App\Models\Produit::class)
                <a href="{{ route('produits.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Nouveau produit
                </a>
            @endcan
        @endauth
    </div>

    @if (session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('produits.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="recherche" value="{{ request('recherche') }}"
               placeholder="Rechercher un produit..."
               class="border border-gray-300 rounded px-3 py-2 flex-1">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">
            Rechercher
        </button>
        @if (request('recherche'))
            <a href="{{ route('produits.index') }}" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
                Réinitialiser
            </a>
        @endif
    </form>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">
                        <a href="{{ route('produits.index', array_merge(request()->query(), ['tri' => 'nom', 'direction' => request('tri') == 'nom' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="hover:underline">
                            Nom
                            @if (request('tri', 'nom') == 'nom')
                                {{ request('direction', 'asc') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3">Catégorie</th>
                    <th class="px-4 py-3">
                        <a href="{{ route('produits.index', array_merge(request()->query(), ['tri' => 'prix', 'direction' => request('tri') == 'prix' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="hover:underline">
                            Prix
                            @if (request('tri') == 'prix')
                                {{ request('direction', 'asc') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ route('produits.index', array_merge(request()->query(), ['tri' => 'stock', 'direction' => request('tri') == 'stock' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="hover:underline">
                            Stock
                            @if (request('tri') == 'stock')
                                {{ request('direction', 'asc') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produits as $produit)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">
                            <a href="{{ route('produits.show', $produit) }}" class="text-blue-600 hover:underline">
                                {{ $produit->nom }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $produit->categorie->nom }}</td>
                        <td class="px-4 py-3">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3">{{ $produit->stock }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('update', $produit)
                                <a href="{{ route('produits.edit', $produit) }}" class="text-sm text-blue-600 hover:underline">
                                    Modifier
                                </a>
                            @endcan

                            @can('delete', $produit)
                                <form method="POST" action="{{ route('produits.destroy', $produit) }}" class="inline"
                                      onsubmit="return confirm('Supprimer ce produit ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:underline">
                                        Supprimer
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Aucun produit trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $produits->links() }}
    </div>
@endsection