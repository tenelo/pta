<?php
// app/Models/Activite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Activite extends Model
{
    use HasFactory;

    protected $fillable = [
        'action_id',
        'code',
        'titre',
        'description',
        'indicateur',
        'unite_mesure',
        'reforme_identifiee',
        'reforme_2023',
        'reforme_cle',
        'realisation_majeure',
        'realisation_2022',
        'objectif_trim1',
        'objectif_trim2',
        'objectif_trim3',
        'objectif_trim4',
        'objectif_annuel',
        'ordre',
        'statut'
    ];

    protected $casts = [
        'reforme_identifiee' => 'boolean',
        'reforme_2023' => 'boolean',
        'reforme_cle' => 'boolean',
        'realisation_majeure' => 'boolean',
        'realisation_2022' => 'decimal:2',
        'objectif_trim1' => 'decimal:2',
        'objectif_trim2' => 'decimal:2',
        'objectif_trim3' => 'decimal:2',
        'objectif_trim4' => 'decimal:2',
        'objectif_annuel' => 'decimal:2',
        'ordre' => 'integer',
        'statut' => 'string'
    ];

    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class);
    }

    public function realisationsTrimestrielles(): HasMany
    {
        return $this->hasMany(RealisationTrimestrielle::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(BudgetActivite::class);
    }

    public function responsables(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'responsables_activites')
                    ->withPivot('type_responsabilite')
                    ->withTimestamps();
    }

    // Méthodes utilitaires
    public function getObjectifTrimestre(int $trimestre): float
    {
        return match($trimestre) {
            1 => $this->objectif_trim1,
            2 => $this->objectif_trim2,
            3 => $this->objectif_trim3,
            4 => $this->objectif_trim4,
            default => 0
        };
    }

    public function getTauxExecutionAnnuel(): float
    {
        if ($this->objectif_annuel == 0) return 0;
        
        $totalRealise = $this->realisationsTrimestrielles()
                           ->sum('valeur_realisee');
        
        return ($totalRealise / $this->objectif_annuel) * 100;
    }

    public function getClassifications(): array
    {
        $classifications = [];
        if ($this->reforme_identifiee) $classifications[] = 'R';
        if ($this->reforme_2023) $classifications[] = 'R23';
        if ($this->reforme_cle) $classifications[] = 'RC';
        if ($this->realisation_majeure) $classifications[] = 'RM';
        
        return $classifications;
    }
}