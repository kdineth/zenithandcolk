FROM php:8.2-cli
WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev \
 && docker-php-ext-install pdo pdo_mysql zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

ENV PORT=8000
EXPOSE 8000
CMD php -d variables_order=EGPCS -S 0.0.0.0:${PORT} -t public
