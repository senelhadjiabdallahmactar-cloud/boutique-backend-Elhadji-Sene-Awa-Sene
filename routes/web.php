<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\AcheteurController;
use App\Http\Controllers\AchatController;


Route::get('/', function () {
    return view('welcome');
})->name('accueil');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Accessible à tout le monde, connecté ou non
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('categories', CategorieController::class);

    Route::resource('produits', ProduitController::class)->except(['index', 'show']);

    Route::resource('acheteurs', AcheteurController::class);

    Route::post('/acheteurs/{acheteur}/acheter', [AchatController::class, 'store'])->name('achats.store');
});