<?php

use App\Models\RefreshToken;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Commande pour nettoyer les refresh tokens expirés
 */
Artisan::command('tokens:prune', function () {
    $count = RefreshToken::pruneExpired();
    $this->info("$count refresh token(s) expiré(s) supprimé(s).");
})->purpose('Supprime les refresh tokens expirés de la base de données');

/**
 * Scheduler : exécute le nettoyage tous les jours à 3h du matin
 */
Schedule::command('tokens:prune')->dailyAt('03:00');
