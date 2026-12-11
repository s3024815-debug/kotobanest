#!/usr/bin/env bash
set -e
cd /var/www/html

echo "Applying KotobaNest N5-N1 platform upgrade..."
php artisan kotobanest:upgrade
php artisan storage:link 2>/dev/null || true
php artisan optimize:clear

echo "KotobaNest platform upgrade complete."
