<?php
// app/Models/Produit.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'effet_id',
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

    public function effet(): BelongsTo
    {
        return $this->belongsTo(Effet::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class)->orderBy('ordre');
    }

    public function indicateurs(): HasMany
    {
        return $this->hasMany(IndicateurProduit::class);
    }
}