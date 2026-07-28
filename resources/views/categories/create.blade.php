@extends('layouts.app')

@section('title', 'Nouvelle catégorie')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvelle catégorie</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('categories.store') }}" class="bg-white p-6 rounded shadow max-w-md">
        @csrf

        <div class="mb-4">
            <label for="nom" class="block text-sm font-medium mb-1">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required autofocus>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" id="description" rows="3"
                      class="w-full border border-gray-300 rounded px-3 py-2">{{ old('description') }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Créer
            </button>
            <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
                Annuler
            </a>
        </div>
    </form>
@endsection