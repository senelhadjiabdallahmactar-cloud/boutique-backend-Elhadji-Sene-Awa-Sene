@extends('layouts.app')

@section('title', 'Modifier l\'acheteur')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier l'acheteur</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('acheteurs.update', $acheteur) }}" class="bg-white p-6 rounded shadow max-w-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nom" class="block text-sm font-medium mb-1">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $acheteur->nom) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required autofocus>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $acheteur->email) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="telephone" class="block text-sm font-medium mb-1">Téléphone</label>
            <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $acheteur->telephone) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Enregistrer
            </button>
            <a href="{{ route('acheteurs.index') }}" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
                Annuler
            </a>
        </div>
    </form>
@endsection