#!/bin/bash
set -e

echo "==> Preparing Laravel for production..."

# Storage link
php artisan storage:link || true

# Cache configurations in production
if [ "$APP_ENV" = "production" ]; then
    echo "==> Caching configuration, routes, and views..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

# Run migrations and seeders if database credentials are provided
if [ -n "$DATABASE_URL" ] || [ -n "$DB_HOST" ]; then
    echo "==> Running database migrations & seeding initial data..."
    php artisan migrate --force --seed || php artisan migrate --force || true
fi

echo "==> Starting Apache web server on port ${PORT:-80}..."
exec apache2-foreground
