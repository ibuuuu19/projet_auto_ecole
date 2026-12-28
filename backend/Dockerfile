FROM php:8.3-cli

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libsqlite3-dev libpq-dev libzip-dev \
    && docker-php-ext-install intl pdo pdo_sqlite pdo_pgsql zip opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . /var/www/html

RUN composer install --no-dev --optimize-autoloader --no-scripts

RUN touch /var/www/html/database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

CMD sh -c "\
php artisan optimize:clear && \
php artisan migrate --force && \
php artisan serve --host=0.0.0.0 --port=\$PORT"