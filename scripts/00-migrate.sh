#!/usr/bin/env bash
set -e
cd /var/www/html

mkdir -p storage bootstrap/cache
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chmod 666 database/database.sqlite
    chmod 777 database
    chown -R nginx:nginx database/database.sqlite database storage bootstrap/cache 2>/dev/null || \
      chown -R www-data:www-data database/database.sqlite database storage bootstrap/cache 2>/dev/null || true
fi

echo "Running migrations..."
php artisan migrate --force
