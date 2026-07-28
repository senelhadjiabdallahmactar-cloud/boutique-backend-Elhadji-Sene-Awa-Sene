<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "API Gestion de Boutique",
    description: "Documentation de l'API REST pour l'application de gestion de boutique (catégories, produits, acheteurs, achats)."
)]
#[OA\Server(
    url: "http://127.0.0.1:8000/api",
    description: "Serveur de développement local"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
abstract class Controller
{
    use AuthorizesRequests;
}