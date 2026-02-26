FROM php:8.4-fpm-alpine

# Installation des dépendances système
RUN apk add --no-cache \
    nginx libpng-dev libzip-dev zip unzip icu-dev git autoconf g++ make openssl-dev

# Extensions PHP
RUN pecl install mongodb redis && docker-php-ext-enable mongodb redis
RUN docker-php-ext-install pdo_mysql gd bcmath zip intl

COPY ./docker/nginx.conf /etc/nginx/http.d/default.conf
WORKDIR /var/www/html

# Copie du script d'entrée
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# On installe composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Étape 1 : Dépendances (pour le cache Docker)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Étape 2 : Copie du code
COPY . .

# Étape 3 : Nettoyage et Optimisation (C'EST ICI QUE ÇA SE JOUE)
# On s'assure qu'aucun fichier de cache local n'est resté
RUN rm -rf bootstrap/cache/*.php
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# Étape 4 : Droits
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
CMD ["sh", "-c", "nginx && php-fpm"]
