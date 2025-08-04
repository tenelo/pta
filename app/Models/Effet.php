<?php
// app/Models/Effet.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Effet extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_travail_id',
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

    public function planTravail(): BelongsTo
    {
        return $this->belongsTo(PlanTravail::class);
    }

    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class)->orderBy('ordre');
    }

    public function getTotalActivites(): int
    {
        return $this->produits()
                    ->withCount(['actions.activites'])
                    ->get()
                    ->sum('actions_count');
    }
}