FROM php:8.4-cli

# Paquetes del sistema y extensiones de PHP para PostgreSQL
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

# Composer: el instalador de dependencias de PHP
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

# Al arrancar: configuracion, tablas, datos de ejemplo (opcional) y servidor
CMD php artisan config:cache && php artisan migrate --force && if [ "$SEED" = "true" ]; then php artisan db:seed --force; fi && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
