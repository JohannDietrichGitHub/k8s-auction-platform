# --- STAGE 2: PHP & Serveur ---
FROM php:8.4-fpm-alpine

# Ajout des dépendances pour compiler l'extension mongodb (autoconf, openssl-dev, etc.)
RUN apk add --no-cache \
    nginx \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    icu-dev \
    git \
    autoconf \
    g++ \
    make \
    openssl-dev

# Installation de l'extension PHP MongoDB
RUN pecl install mongodb && docker-php-ext-enable mongodb

RUN docker-php-ext-install pdo_mysql gd bcmath zip intl

# Configuration de Nginx
COPY ./docker/nginx.conf /etc/nginx/http.d/default.conf

WORKDIR /var/www/html

# 1. On copie UNIQUEMENT les fichiers de dépendances d'abord
COPY composer.json composer.lock ./

# 2. On installe les dépendances SANS le reste du code
# Cela crée un cache Docker spécifique aux dépendances
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# 3. Maintenant on copie le reste du code
COPY . .

# 4. On génère l'autoloader FINAL à l'intérieur de l'image
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative --no-scripts

# 5. Droits d'accès
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
CMD ["sh", "-c", "nginx && php-fpm"]
