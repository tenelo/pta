<?php
// app/Models/Action.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Action extends Model
{
    use HasFactory;

    protected $fillable = [
        'produit_id',
        'code',
        'titre',
        'description',
        'ordre',
        'statut'
    ];

    protected $casts = [
        'ordre' => 'integer',
        'statut' => 'string'
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class)->orderBy('ordre');
    }

    public function getTauxAvancement(): float
    {
        $totalActivites = $this->activites->count();
        if ($totalActivites === 0) return 0;

        $activitesTerminees = $this->activites->filter(function ($activite) {
            return $activite->getTauxExecutionAnnuel() >= 100;
        })->count();

        return ($activitesTerminees / $totalActivites) * 100;
    }
}