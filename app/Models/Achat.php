<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achat extends Model
{
    use HasFactory;

    protected $fillable = [
        'acheteur_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
        'date_achat',
    ];

    protected $casts = [
        'date_achat' => 'date',
        'prix_unitaire' => 'decimal:2',
    ];

    public function acheteur(): BelongsTo
    {
        return $this->belongsTo(Acheteur::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function getTotalAttribute(): float
    {
        return $this->quantite * $this->prix_unitaire;
    }
}