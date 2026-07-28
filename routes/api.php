<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\AcheteurController;
use App\Http\Controllers\Api\AchatController;

Route::post('/login', [AuthController::class, 'login']);

// Accessible sans connexion (lecture seule)
Route::get('/categories', [CategorieController::class, 'index']);
Route::get('/produits', [ProduitController::class, 'index']);
Route::get('/produits/{produit}', [ProduitController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('categories', CategorieController::class)->except(['index']);

    Route::apiResource('produits', ProduitController::class)->except(['index', 'show']);

    Route::apiResource('acheteurs', AcheteurController::class);

    Route::post('/acheteurs/{acheteur}/acheter', [AchatController::class, 'store']);
});