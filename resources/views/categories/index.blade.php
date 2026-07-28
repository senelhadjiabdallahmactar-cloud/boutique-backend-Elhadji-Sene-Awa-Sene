@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Catégories</h1>

        @can('create', App\Models\Categorie::class)
            <a href="{{ route('categories.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Nouvelle catégorie
            </a>
        @endcan
    </div>

    @if (session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('categories.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="recherche" value="{{ request('recherche') }}"
               placeholder="Rechercher une catégorie..."
               class="border border-gray-300 rounded px-3 py-2 flex-1">
        <input type="hidden" name="tri" value="{{ request('tri', 'nom') }}">
        <input type="hidden" name="direction" value="{{ request('direction', 'asc') }}">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">
            Rechercher
        </button>
        @if (request('recherche'))
            <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
                Réinitialiser
            </a>
        @endif
    </form>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">
                        <a href="{{ route('categories.index', array_merge(request()->query(), ['tri' => 'nom', 'direction' => request('tri') == 'nom' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}"
                           class="hover:underline">
                            Nom
                            @if (request('tri', 'nom') == 'nom')
                                {{ request('direction', 'asc') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $categorie)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">
                            <a href="{{ route('categories.show', $categorie) }}" class="text-blue-600 hover:underline">
                                {{ $categorie->nom }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $categorie->description ?? '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('update', $categorie)
                                <a href="{{ route('categories.edit', $categorie) }}" class="text-sm text-blue-600 hover:underline">
                                    Modifier
                                </a>
                            @endcan

                            @can('delete', $categorie)
                                <form method="POST" action="{{ route('categories.destroy', $categorie) }}" class="inline"
                                      onsubmit="return confirm('Supprimer cette catégorie ?');">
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
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                            Aucune catégorie trouvée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
@endsection