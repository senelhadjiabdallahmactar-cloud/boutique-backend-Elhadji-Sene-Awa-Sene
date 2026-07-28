<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acheteur;
use App\Models\Produit;
use App\Models\Achat;
use App\Http\Requests\StoreAchatRequest;
use App\Http\Resources\AchatResource;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Achats", description: "Enregistrement des achats effectués par les acheteurs")]
class AchatController extends Controller
{
    #[OA\Post(
        path: "/acheteurs/{id}/acheter",
        summary: "Enregistrer un achat",
        description: "Enregistre un nouvel achat pour un acheteur donné : sélectionne un produit, une quantité et une date. Le prix du produit est figé au moment de l'achat, et le stock est automatiquement décrémenté.",
        security: [["bearerAuth" => []]],
        tags: ["Achats"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant de l'acheteur",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["produit_id", "quantite", "date_achat"],
                properties: [
                    new OA\Property(property: "produit_id", type: "integer", example: 2),
                    new OA\Property(property: "quantite", type: "integer", example: 3),
                    new OA\Property(property: "date_achat", type: "string", format: "date", example: "2026-07-26"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Achat enregistré avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Acheteur ou produit introuvable"),
            new OA\Response(response: 422, description: "Erreur de validation ou stock insuffisant"),
        ]
    )]
    public function store(StoreAchatRequest $request, Acheteur $acheteur)
    {
        $produit = Produit::findOrFail($request->produit_id);

        if ($produit->stock < $request->quantite) {
            return response()->json([
                'message' => "Stock insuffisant. Il ne reste que {$produit->stock} unité(s) de {$produit->nom}.",
            ], 422);
        }

        $achat = Achat::create([
            'acheteur_id' => $acheteur->id,
            'produit_id' => $produit->id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $produit->prix,
            'date_achat' => $request->date_achat,
        ]);

        $produit->decrement('stock', $request->quantite);

        $achat->load('produit.categorie');

        return new AchatResource($achat);
    }
}