<?php
// app/Models/PlanTravail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanTravail extends Model
{
    use HasFactory;

    protected $table = 'plans_travail';

    protected $fillable = [
        'organisation_id',
        'annee',
        'titre',
        'description',
        'statut',
        'date_debut',
        'date_fin',
        'created_by',
        'validated_by',
        'validated_at'
    ];

    protected $casts = [
        'annee' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'validated_at' => 'datetime',
        'statut' => 'string'
    ];

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function effets(): HasMany
    {
        return $this->hasMany(Effet::class)->orderBy('ordre');
    }

    // Méthodes utilitaires
    public function getTotalActivites(): int
    {
        return $this->effets()
                    ->withCount(['produits.actions.activites'])
                    ->get()
                    ->sum('produits_count');
    }

    public function getTauxAvancement(): float
    {
        // Calcul du taux d'avancement global du plan
        $totalActivites = $this->getTotalActivites();
        if ($totalActivites === 0) return 0;

        $activitesTerminees = 0;
        foreach ($this->effets as $effet) {
            foreach ($effet->produits as $produit) {
                foreach ($produit->actions as $action) {
                    foreach ($action->activites as $activite) {
                        if ($activite->getTauxExecutionAnnuel() >= 100) {
                            $activitesTerminees++;
                        }
                    }
                }
            }
        }

        return ($activitesTerminees / $totalActivites) * 100;
    }
}