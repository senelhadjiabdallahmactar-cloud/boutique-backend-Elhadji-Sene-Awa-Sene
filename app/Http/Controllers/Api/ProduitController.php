<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Resources\ProduitResource;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Produits", description: "Gestion du catalogue de produits")]
class ProduitController extends Controller
{
    #[OA\Get(
        path: "/produits",
        summary: "Lister les produits",
        description: "Retourne la liste paginée des produits, accessible sans authentification (catalogue public).",
        tags: ["Produits"],
        parameters: [
            new OA\Parameter(
                name: "recherche",
                description: "Filtre les produits par nom",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Liste des produits récupérée avec succès"),
        ]
    )]
    public function index(Request $request)
    {
        $query = Produit::with('categorie');

        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%' . $request->recherche . '%');
        }

        $tri = $request->get('tri', 'nom');
        $direction = $request->get('direction', 'asc');

        $colonnesAutorisees = ['nom', 'prix', 'stock', 'created_at'];
        if (!in_array($tri, $colonnesAutorisees)) {
            $tri = 'nom';
        }

        $produits = $query->orderBy($tri, $direction)->paginate(10);

        return ProduitResource::collection($produits);
    }

    #[OA\Post(
        path: "/produits",
        summary: "Créer un produit",
        description: "Crée un nouveau produit. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Produits"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nom", "prix", "stock", "categorie_id"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Jus d'orange 1L"),
                    new OA\Property(property: "prix", type: "number", format: "float", example: 1500),
                    new OA\Property(property: "stock", type: "integer", example: 30),
                    new OA\Property(property: "categorie_id", type: "integer", example: 2),
                    new OA\Property(property: "description", type: "string", example: "Jus 100% naturel"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Produit créé avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 422, description: "Erreur de validation"),
        ]
    )]
    public function store(StoreProduitRequest $request)
    {
        $produit = Produit::create($request->validated());
        $produit->load('categorie');

        return new ProduitResource($produit);
    }

    #[OA\Get(
        path: "/produits/{id}",
        summary: "Détail d'un produit",
        description: "Retourne le détail d'un produit, accessible sans authentification.",
        tags: ["Produits"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant du produit",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Produit trouvé"),
            new OA\Response(response: 404, description: "Produit introuvable"),
        ]
    )]
    public function show(Produit $produit)
    {
        $produit->load('categorie');

        return new ProduitResource($produit);
    }

    #[OA\Put(
        path: "/produits/{id}",
        summary: "Modifier un produit",
        description: "Modifie un produit existant. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Produits"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant du produit",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nom", "prix", "stock", "categorie_id"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Jus d'orange 1L"),
                    new OA\Property(property: "prix", type: "number", format: "float", example: 1600),
                    new OA\Property(property: "stock", type: "integer", example: 25),
                    new OA\Property(property: "categorie_id", type: "integer", example: 2),
                    new OA\Property(property: "description", type: "string", example: "Jus 100% naturel"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Produit modifié avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Produit introuvable"),
            new OA\Response(response: 422, description: "Erreur de validation"),
        ]
    )]
    public function update(StoreProduitRequest $request, Produit $produit)
    {
        $this->authorize('update', $produit);

        $produit->update($request->validated());
        $produit->load('categorie');

        return new ProduitResource($produit);
    }

    #[OA\Delete(
        path: "/produits/{id}",
        summary: "Supprimer un produit",
        description: "Supprime un produit. Refusé si des achats y sont rattachés. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Produits"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant du produit",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Produit supprimé avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Produit introuvable"),
            new OA\Response(response: 409, description: "Suppression impossible : des achats sont rattachés à ce produit"),
        ]
    )]
    public function destroy(Produit $produit)
    {
        $this->authorize('delete', $produit);

        if ($produit->achats()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer : ce produit a des achats enregistrés.',
            ], 409);
        }

        $produit->delete();

        return response()->json(['message' => 'Produit supprimé avec succès.'], 200);
    }
}