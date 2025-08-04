<?php
// app/Models/RealisationTrimestrielle.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealisationTrimestrielle extends Model
{
    use HasFactory;

    protected $table = 'realisations_trimestrielles';

    protected $fillable = [
        'activite_id',
        'trimestre',
        'annee',
        'valeur_realisee',
        'taux_execution',
        'commentaires',
        'obstacles',
        'mesures_correctives',
        'saisie_par',
        'saisie_le',
        'valide_par',
        'valide_le',
        'statut'
    ];

    protected $casts = [
        'trimestre' => 'integer',
        'annee' => 'integer',
        'valeur_realisee' => 'decimal:2',
        'taux_execution' => 'decimal:2',
        'saisie_le' => 'datetime',
        'valide_le' => 'datetime',
        'statut' => 'string'
    ];

    public function activite(): BelongsTo
    {
        return $this->belongsTo(Activite::class);
    }

    public function saisiePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'saisie_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function calculerTauxExecution(): void
    {
        $objectif = $this->activite->getObjectifTrimestre($this->trimestre);
        
        if ($objectif > 0) {
            $this->taux_execution = ($this->valeur_realisee / $objectif) * 100;
        } else {
            $this->taux_execution = 0;
        }
    }

    public function getPerformanceAttribute(): string
    {
        return match(true) {
            $this->taux_execution >= 100 => 'Excellent',
            $this->taux_execution >= 80 => 'Bon',
            $this->taux_execution >= 60 => 'Moyen',
            default => 'Faible'
        };
    }

    public function getColorClassAttribute(): string
    {
        return match(true) {
            $this->taux_execution >= 100 => 'success',
            $this->taux_execution >= 80 => 'primary',
            $this->taux_execution >= 60 => 'warning',
            default => 'danger'
        };
    }
}