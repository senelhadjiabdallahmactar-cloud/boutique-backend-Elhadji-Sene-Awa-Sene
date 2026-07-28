<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Http\Requests\StoreCategorieRequest;
use App\Http\Resources\CategorieResource;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Catégories", description: "Gestion des catégories de produits")]
class CategorieController extends Controller
{
    #[OA\Get(
        path: "/categories",
        summary: "Lister les catégories",
        description: "Retourne la liste paginée des catégories, avec recherche possible par nom.",
        security: [["bearerAuth" => []]],
        tags: ["Catégories"],
        parameters: [
            new OA\Parameter(
                name: "recherche",
                description: "Filtre les catégories par nom (recherche partielle)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "page",
                description: "Numéro de la page à afficher",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Liste des catégories récupérée avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
        ]
    )]
    public function index(Request $request)
    {

        $query = Categorie::withCount('produits');

        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%' . $request->recherche . '%');
        }

        $categories = $query->orderBy('nom')->paginate(10);

        return CategorieResource::collection($categories);
    }

    #[OA\Post(
        path: "/categories",
        summary: "Créer une catégorie",
        description: "Crée une nouvelle catégorie. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Catégories"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nom"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Électronique"),
                    new OA\Property(property: "description", type: "string", example: "Appareils électroniques divers"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Catégorie créée avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant (employé non autorisé)"),
            new OA\Response(response: 422, description: "Erreur de validation (nom manquant ou déjà utilisé)"),
        ]
    )]
    public function store(StoreCategorieRequest $request)
    {
        $categorie = Categorie::create($request->validated());

        return new CategorieResource($categorie);
    }

    #[OA\Get(
        path: "/categories/{id}",
        summary: "Détail d'une catégorie",
        description: "Retourne le détail d'une catégorie précise, avec le nombre de produits associés.",
        security: [["bearerAuth" => []]],
        tags: ["Catégories"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant de la catégorie",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Catégorie trouvée"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 404, description: "Catégorie introuvable"),
        ]
    )]
    public function show(Categorie $categorie)
    {
        $this->authorize('view', $categorie);

        $categorie->loadCount('produits');

        return new CategorieResource($categorie);
    }

    #[OA\Put(
        path: "/categories/{id}",
        summary: "Modifier une catégorie",
        description: "Modifie une catégorie existante. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Catégories"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant de la catégorie",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nom"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Électroménager"),
                    new OA\Property(property: "description", type: "string", example: "Appareils pour la maison"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Catégorie modifiée avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Catégorie introuvable"),
            new OA\Response(response: 422, description: "Erreur de validation"),
        ]
    )]
    public function update(StoreCategorieRequest $request, Categorie $categorie)
    {
        $categorie->update($request->validated());

        return new CategorieResource($categorie);
    }

    #[OA\Delete(
        path: "/categories/{id}",
        summary: "Supprimer une catégorie",
        description: "Supprime une catégorie. Refusé si des produits y sont encore rattachés. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Catégories"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant de la catégorie",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Catégorie supprimée avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Catégorie introuvable"),
            new OA\Response(response: 409, description: "Suppression impossible : des produits sont rattachés à cette catégorie"),
        ]
    )]
    public function destroy(Categorie $categorie)
    {
        $this->authorize('delete', $categorie);

        if ($categorie->produits()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer : des produits sont rattachés à cette catégorie.',
            ], 409);
        }

        $categorie->delete();

        return response()->json(['message' => 'Catégorie supprimée avec succès.'], 200);
    }
}