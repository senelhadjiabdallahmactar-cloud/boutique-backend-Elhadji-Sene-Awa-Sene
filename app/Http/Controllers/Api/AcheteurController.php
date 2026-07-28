<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acheteur;
use App\Http\Requests\StoreAcheteurRequest;
use App\Http\Resources\AcheteurResource;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Acheteurs", description: "Gestion des acheteurs et de leur historique d'achats")]
class AcheteurController extends Controller
{
    #[OA\Get(
        path: "/acheteurs",
        summary: "Lister les acheteurs",
        description: "Retourne la liste paginée des acheteurs, avec recherche possible par nom.",
        security: [["bearerAuth" => []]],
        tags: ["Acheteurs"],
        parameters: [
            new OA\Parameter(
                name: "recherche",
                description: "Filtre les acheteurs par nom",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Liste des acheteurs récupérée avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
        ]
    )]
    public function index(Request $request)
    {
        $this->authorize('viewAny', Acheteur::class);

        $query = Acheteur::query();

        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%' . $request->recherche . '%');
        }

        $acheteurs = $query->orderBy('nom')->paginate(10);

        return AcheteurResource::collection($acheteurs);
    }

    #[OA\Post(
        path: "/acheteurs",
        summary: "Créer un acheteur",
        description: "Crée un nouvel acheteur. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Acheteurs"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nom", "email"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Fatou Diop"),
                    new OA\Property(property: "email", type: "string", example: "fatou.diop@example.com"),
                    new OA\Property(property: "telephone", type: "string", example: "77 123 45 67"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Acheteur créé avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 422, description: "Erreur de validation"),
        ]
    )]
    public function store(StoreAcheteurRequest $request)
    {
        $acheteur = Acheteur::create($request->validated());

        return new AcheteurResource($acheteur);
    }

    #[OA\Get(
        path: "/acheteurs/{id}",
        summary: "Détail d'un acheteur",
        description: "Retourne le détail d'un acheteur avec son historique d'achats complet.",
        security: [["bearerAuth" => []]],
        tags: ["Acheteurs"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant de l'acheteur",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Acheteur trouvé"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 404, description: "Acheteur introuvable"),
        ]
    )]
    public function show(Acheteur $acheteur)
    {
        $this->authorize('view', $acheteur);

        $acheteur->load('achats.produit.categorie');

        return new AcheteurResource($acheteur);
    }

    #[OA\Put(
        path: "/acheteurs/{id}",
        summary: "Modifier un acheteur",
        description: "Modifie un acheteur existant. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Acheteurs"],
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
                required: ["nom", "email"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Fatou Diop"),
                    new OA\Property(property: "email", type: "string", example: "fatou.diop@example.com"),
                    new OA\Property(property: "telephone", type: "string", example: "77 123 45 67"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Acheteur modifié avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Acheteur introuvable"),
            new OA\Response(response: 422, description: "Erreur de validation"),
        ]
    )]
    public function update(StoreAcheteurRequest $request, Acheteur $acheteur)
    {
        $this->authorize('update', $acheteur);

        $acheteur->update($request->validated());

        return new AcheteurResource($acheteur);
    }

    #[OA\Delete(
        path: "/acheteurs/{id}",
        summary: "Supprimer un acheteur",
        description: "Supprime un acheteur. Refusé si des achats y sont rattachés. Réservé aux rôles gestionnaire et admin.",
        security: [["bearerAuth" => []]],
        tags: ["Acheteurs"],
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Identifiant de l'acheteur",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Acheteur supprimé avec succès"),
            new OA\Response(response: 401, description: "Non authentifié"),
            new OA\Response(response: 403, description: "Rôle insuffisant"),
            new OA\Response(response: 404, description: "Acheteur introuvable"),
            new OA\Response(response: 409, description: "Suppression impossible : des achats sont rattachés à cet acheteur"),
        ]
    )]
    public function destroy(Acheteur $acheteur)
    {
        $this->authorize('delete', $acheteur);

        if ($acheteur->achats()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer : cet acheteur a des achats enregistrés.',
            ], 409);
        }

        $acheteur->delete();

        return response()->json(['message' => 'Acheteur supprimé avec succès.'], 200);
    }
}