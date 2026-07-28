<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Acheteur;

class StoreAchatRequest extends FormRequest
{
    public function authorize(): bool
    {
        $acheteur = $this->route('acheteur');

        return $this->user()->can('enregistrerAchat', $acheteur);
    }

    public function rules(): array
    {
        return [
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'date_achat' => 'required|date|before_or_equal:today',
        ];
    }

    public function messages(): array
    {
        return [
            'produit_id.required' => 'Vous devez sélectionner un produit.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.min' => 'La quantité doit être au moins 1.',
            'date_achat.before_or_equal' => 'La date d\'achat ne peut pas être dans le futur.',
        ];
    }
}