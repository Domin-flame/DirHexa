FROM php:8.5-cli

# Outils pour Composer ; pdo_sqlite, mbstring, fileinfo... sont déjà dans l'image PHP
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Couche séparée : les dépendances ne sont réinstallées que si composer.json change
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-scripts

EXPOSE 8000
