<?php
// app/Models/IndicateurProduit.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndicateurProduit extends Model
{
    use HasFactory;

    protected $table = 'indicateurs_produits';

    protected $fillable = [
        'produit_id',
        'nom',
        'unite_mesure',
        'valeur_base',
        'annee_base',
        'valeur_cible',
        'description'
    ];

    protected $casts = [
        'valeur_base' => 'decimal:2',
        'annee_base' => 'integer',
        'valeur_cible' => 'decimal:2'
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function getEvolutionAttribute(): ?float
    {
        if ($this->valeur_base === null || $this->valeur_cible === null) {
            return null;
        }

        if ($this->valeur_base == 0) return null;

        return (($this->valeur_cible - $this->valeur_base) / $this->valeur_base) * 100;
    }

    public function getStatutAtteinte(): string
    {
        if ($this->valeur_base === null || $this->valeur_cible === null) {
            return 'Non défini';
        }

        if ($this->valeur_cible > $this->valeur_base) {
            return 'Objectif d\'amélioration';
        } elseif ($this->valeur_cible < $this->valeur_base) {
            return 'Objectif de réduction';
        } else {
            return 'Maintien du niveau';
        }
    }
}