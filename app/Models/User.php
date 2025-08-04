<?php
// app/Models/User.php (REMPLACER le contenu existant)
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'organisation_id',
        'nom',
        'prenoms',
        'email',
        'password',
        'role',
        'structure_service',
        'poste',
        'telephone',
        'statut'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'derniere_connexion' => 'datetime',
        'password' => 'hashed',
        'role' => 'string',
        'statut' => 'string'
    ];

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function activitesResponsable(): BelongsToMany
    {
        return $this->belongsToMany(Activite::class, 'responsables_activites')
                    ->withPivot('type_responsabilite')
                    ->withTimestamps();
    }

    public function logsActivites(): HasMany
    {
        return $this->hasMany(LogActivite::class);
    }

    public function realisationsSaisies(): HasMany
    {
        return $this->hasMany(RealisationTrimestrielle::class, 'saisie_par');
    }

    public function realisationsValidees(): HasMany
    {
        return $this->hasMany(RealisationTrimestrielle::class, 'valide_par');
    }

    // Accesseurs
    public function getFullNameAttribute(): string
    {
        return $this->prenoms . ' ' . $this->nom;
    }

    // Méthodes de rôle
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdminOrganisation(): bool
    {
        return $this->role === 'admin_organisation';
    }

    public function canEdit(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_organisation', 'saisie']);
    }

    public function canValidate(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_organisation']);
    }
}