<?php
// app/Models/Notification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titre',
        'message',
        'type',
        'lue',
        'lue_le',
        'url_action'
    ];

    protected $casts = [
        'lue' => 'boolean',
        'lue_le' => 'datetime',
        'type' => 'string'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function marquerCommeLue(): void
    {
        $this->update([
            'lue' => true,
            'lue_le' => now()
        ]);
    }

    public function getTypeClassAttribute(): string
    {
        return match($this->type) {
            'succes' => 'alert-success',
            'attention' => 'alert-warning',
            'erreur' => 'alert-danger',
            default => 'alert-info'
        };
    }

    public function getIconeAttribute(): string
    {
        return match($this->type) {
            'succes' => 'fas fa-check-circle',
            'attention' => 'fas fa-exclamation-triangle',
            'erreur' => 'fas fa-times-circle',
            default => 'fas fa-info-circle'
        };
    }

    public static function creerPour(int $userId, string $titre, string $message, string $type = 'info', ?string $urlAction = null): void
    {
        static::create([
            'user_id' => $userId,
            'titre' => $titre,
            'message' => $message,
            'type' => $type,
            'url_action' => $urlAction
        ]);
    }

    public static function diffuser(array $userIds, string $titre, string $message, string $type = 'info', ?string $urlAction = null): void
    {
        foreach ($userIds as $userId) {
            static::creerPour($userId, $titre, $message, $type, $urlAction);
        }
    }
}