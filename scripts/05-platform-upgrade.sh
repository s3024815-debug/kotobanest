#!/usr/bin/env bash
set -e
cd /var/www/html

MARKER=/tmp/kotobanest-initial-seed
if [ -f "$MARKER" ]; then
    echo "Applying initial KotobaNest N5-N1 platform upgrade..."
    php artisan kotobanest:upgrade
    rm -f "$MARKER"
else
    echo "Existing curriculum: skipping automatic content and pricing changes."
fi

php artisan storage:link 2>/dev/null || true
php artisan optimize:clear

echo "KotobaNest startup complete."
