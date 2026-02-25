#!/bin/sh
set -e

# Nettoyage des caches au démarrage
echo "Lancement du nettoyage..."
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*.php

# Si on est en local (présence de composer.json)
if [ -f "composer.json" ]; then
    echo "Optimisation de l'autoload..."
    composer dump-autoload --optimize
fi

# Droits d'accès
chown -R www-data:www-data storage bootstrap/cache

# Exécuter les migrations
echo "Exécution des migrations..."
php artisan migrate --force

# Exécuter le seeding
echo "Seeding de la base de données..."
php artisan db:seed --force

# Lancer la commande initiale (nginx && php-fpm)
exec "$@"
