<?php
// app/Models/Organisation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'nom_complet',
        'description',
        'adresse',
        'telephone',
        'email',
        'statut'
    ];

    protected $casts = [
        'statut' => 'string'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function plansTravail(): HasMany
    {
        return $this->hasMany(PlanTravail::class);
    }

    public function getUsersActifs(): HasMany
    {
        return $this->users()->where('statut', 'actif');
    }

    public function getAdmins(): HasMany
    {
        return $this->users()->whereIn('role', ['super_admin', 'admin_organisation']);
    }
}