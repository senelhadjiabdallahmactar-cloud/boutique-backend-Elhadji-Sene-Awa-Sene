<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AchatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'produit' => new ProduitResource($this->whenLoaded('produit')),
            'quantite' => $this->quantite,
            'prix_unitaire' => $this->prix_unitaire,
            'total' => $this->total,
            'date_achat' => $this->date_achat,
        ];
    }
}