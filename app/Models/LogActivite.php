<?php
// app/Models/LogActivite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogActivite extends Model
{
    use HasFactory;

    protected $table = 'logs_activites';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'entite_type',
        'entite_id',
        'details',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $action, ?Model $entite = null, array $details = []): void
    {
        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entite_type' => $entite ? get_class($entite) : null,
            'entite_id' => $entite?->getKey(),
            'details' => $details,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now()
        ]);
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'connexion' => 'Connexion',
            'deconnexion' => 'Déconnexion',
            'creation_plan_travail' => 'Création de plan de travail',
            'modification_plan_travail' => 'Modification de plan de travail',
            'validation_plan_travail' => 'Validation de plan de travail',
            'creation_activite' => 'Création d\'activité',
            'modification_activite' => 'Modification d\'activité',
            'creation_realisation' => 'Saisie de réalisation',
            'modification_realisation' => 'Modification de réalisation',
            'validation_realisation' => 'Validation de réalisation',
            'creation_utilisateur' => 'Création d\'utilisateur',
            'modification_utilisateur' => 'Modification d\'utilisateur',
            'suppression_utilisateur' => 'Suppression d\'utilisateur',
            'changement_mot_de_passe' => 'Changement de mot de passe',
            'reset_password' => 'Réinitialisation de mot de passe',
            'tentative_connexion_echec' => 'Tentative de connexion échouée',
            default => ucfirst(str_replace('_', ' ', $this->action))
        };
    }

    public function getTypeClassAttribute(): string
    {
        return match($this->action) {
            'connexion', 'creation_plan_travail', 'creation_activite', 'creation_realisation', 'creation_utilisateur' => 'success',
            'modification_plan_travail', 'modification_activite', 'modification_realisation', 'modification_utilisateur' => 'warning',
            'suppression_utilisateur', 'tentative_connexion_echec' => 'danger',
            'validation_plan_travail', 'validation_realisation' => 'primary',
            'deconnexion' => 'secondary',
            default => 'info'
        };
    }
}