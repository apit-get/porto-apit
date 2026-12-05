# Rental Console Laravel container for Render.
# PHP 8.2 is used as a compatible runtime for Laravel 10.
# Upgrade Laravel/dependencies to a currently supported release before public exposure.

FROM php:8.2-apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libzip-dev libicu-dev libxml2-dev libonig-dev libcurl4-openssl-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring bcmath exif pcntl \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
COPY . .

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /var/www/private/identity \
    && chown -R www-data:www-data storage bootstrap/cache /var/www/private \
    && chmod -R ug+rwX storage bootstrap/cache /var/www/private

RUN composer dump-autoload --no-dev --optimize --no-interaction && php artisan package:discover --ansi
COPY docker/render-entrypoint.sh /usr/local/bin/render-entrypoint
RUN chmod +x /usr/local/bin/render-entrypoint
EXPOSE 10000
ENTRYPOINT ["render-entrypoint"]
