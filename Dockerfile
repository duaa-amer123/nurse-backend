FROM php:8.3-cli
RUN apt-get update && apt-get install -y git unzip libzip-dev libonig-dev libsqlite3-dev libicu-dev libpng-dev libjpeg-dev libfreetype6-dev && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install pdo_sqlite mbstring zip bcmath intl gd exif pcntl sockets
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction && touch database/database.sqlite && chmod -R 775 storage bootstrap/cache database
CMD sh -c "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"
