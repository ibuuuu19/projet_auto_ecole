FROM php:8.3-cli

WORKDIR /var/www/html

# Installer PHP extensions + Node.js/npm
RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libsqlite3-dev libpq-dev libzip-dev \
    nodejs npm \
    && docker-php-ext-install intl pdo pdo_sqlite pdo_pgsql zip opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copier d'abord les fichiers de dépendances pour profiter du cache Docker
COPY package.json package-lock.json ./
RUN npm install

# Copier le reste du code
COPY . /var/www/html

# Compiler les assets Vite (génère public/build/manifest.json)
RUN npm run build

RUN composer install --no-dev --optimize-autoloader --no-scripts

RUN touch /var/www/html/database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

CMD sh -c "\
php artisan migrate --force && \
php artisan db:seed --class=SuperAdminSeeder --force && \
php artisan optimize:clear && \
php artisan serve --host=0.0.0.0 --port=\$PORT"