#!/usr/bin/env bash
set -e

php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations safely in production
php artisan migrate --force || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

PORT_TO_USE="${PORT:-8000}"
exec php -S 0.0.0.0:"$PORT_TO_USE" -t public    