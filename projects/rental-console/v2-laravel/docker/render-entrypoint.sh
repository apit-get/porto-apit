#!/bin/sh
set -eu

PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

: "${APP_KEY:?APP_KEY must be set in Render environment variables}"
: "${APP_URL:?APP_URL must be set in Render environment variables}"
: "${DB_HOST:?DB_HOST must be set in Render environment variables}"
: "${DB_DATABASE:?DB_DATABASE must be set in Render environment variables}"
: "${DB_USERNAME:?DB_USERNAME must be set in Render environment variables}"
: "${DB_PASSWORD:?DB_PASSWORD must be set in Render environment variables}"

export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export SESSION_DRIVER="${SESSION_DRIVER:-file}"
export CACHE_DRIVER="${CACHE_DRIVER:-file}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"
export PRIVATE_UPLOAD_DIR="${PRIVATE_UPLOAD_DIR:-/var/www/private/identity}"

mkdir -p "$PRIVATE_UPLOAD_DIR" storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data "$PRIVATE_UPLOAD_DIR" storage bootstrap/cache
chmod -R ug+rwX "$PRIVATE_UPLOAD_DIR" storage bootstrap/cache

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link || true
exec apache2-foreground
