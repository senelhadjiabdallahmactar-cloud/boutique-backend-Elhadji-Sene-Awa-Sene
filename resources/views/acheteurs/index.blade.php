@extends('layouts.app')

@section('title', 'Acheteurs')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Acheteurs</h1>

        @can('create', App\Models\Acheteur::class)
            <a href="{{ route('acheteurs.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Nouvel acheteur
            </a>
        @endcan
    </div>

    @if (session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('acheteurs.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="recherche" value="{{ request('recherche') }}"
               placeholder="Rechercher un acheteur..."
               class="border border-gray-300 rounded px-3 py-2 flex-1">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">
            Rechercher
        </button>
        @if (request('recherche'))
            <a href="{{ route('acheteurs.index') }}" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
                Réinitialiser
            </a>
        @endif
    </form>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">
                        <a href="{{ route('acheteurs.index', array_merge(request()->query(), ['tri' => 'nom', 'direction' => request('tri') == 'nom' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="hover:underline">
                            Nom
                            @if (request('tri', 'nom') == 'nom')
                                {{ request('direction', 'asc') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($acheteurs as $acheteur)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">
                            <a href="{{ route('acheteurs.show', $acheteur) }}" class="text-blue-600 hover:underline">
                                {{ $acheteur->nom }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $acheteur->email }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $acheteur->telephone ?? '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('update', $acheteur)
                                <a href="{{ route('acheteurs.edit', $acheteur) }}" class="text-sm text-blue-600 hover:underline">
                                    Modifier
                                </a>
                            @endcan

                            @can('delete', $acheteur)
                                <form method="POST" action="{{ route('acheteurs.destroy', $acheteur) }}" class="inline"
                                      onsubmit="return confirm('Supprimer cet acheteur ?');">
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
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                            Aucun acheteur trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $acheteurs->links() }}
    </div>
@endsection