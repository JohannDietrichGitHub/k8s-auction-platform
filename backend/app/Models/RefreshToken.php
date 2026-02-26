<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class RefreshToken extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'refresh_tokens';

    protected $fillable = [
        'user_id',
        'token_hash',
        'expires_at',
        'user_agent',
        'ip_address',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vérifie si le token est expiré
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Supprime les tokens expirés
     */
    public static function pruneExpired(): int
    {
        return self::where('expires_at', '<', now())->delete();
    }
}
