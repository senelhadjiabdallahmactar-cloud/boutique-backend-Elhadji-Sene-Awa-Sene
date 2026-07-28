@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Connexion</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded shadow max-w-md">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2" required autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium mb-1">Mot de passe</label>
            <input type="password" name="password" id="password"
                   class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
            Se connecter
        </button>

        <p class="text-sm text-gray-600 mt-4">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">S'inscrire</a>
        </p>
    </form>
@endsection