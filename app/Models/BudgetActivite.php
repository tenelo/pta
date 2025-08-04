<?php
// app/Models/BudgetActivite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetActivite extends Model
{
    use HasFactory;

    protected $table = 'budgets_activites';

    protected $fillable = [
        'activite_id',
        'annee',
        'budget_previsionnel',
        'budget_alloue',
        'budget_execute',
        'source_financement',
        'partenaire_financier'
    ];

    protected $casts = [
        'annee' => 'integer',
        'budget_previsionnel' => 'decimal:2',
        'budget_alloue' => 'decimal:2',
        'budget_execute' => 'decimal:2'
    ];

    public function activite(): BelongsTo
    {
        return $this->belongsTo(Activite::class);
    }

    public function getTauxExecutionBudgetaire(): float
    {
        if ($this->budget_alloue == 0) return 0;
        return ($this->budget_execute / $this->budget_alloue) * 100;
    }

    public function getTauxAllocation(): float
    {
        if ($this->budget_previsionnel == 0) return 0;
        return ($this->budget_alloue / $this->budget_previsionnel) * 100;
    }

    public function getBudgetRestant(): float
    {
        return $this->budget_alloue - $this->budget_execute;
    }

    public function getStatutBudgetaire(): string
    {
        $taux = $this->getTauxExecutionBudgetaire();
        
        return match(true) {
            $taux >= 90 => 'Exécuté',
            $taux >= 50 => 'En cours',
            $taux > 0 => 'Démarré',
            default => 'Non démarré'
        };
    }
}