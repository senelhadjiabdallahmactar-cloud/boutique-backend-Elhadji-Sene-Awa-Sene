@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Bienvenue sur Gestion de Boutique</h1>

    <p class="text-gray-600">
        Application de gestion de catégories, produits, acheteurs et achats.
    </p>

    @auth
        <p class="mt-4 text-sm text-gray-500">
            Connecté en tant que <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->role }})
        </p>
    @endauth
@endsection