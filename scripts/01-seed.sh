#!/usr/bin/env bash
set -e
cd /var/www/html

# Seed only an empty curriculum; do not overwrite admin edits on startup.
MARKER=/tmp/kotobanest-initial-seed
rm -f "$MARKER"
COURSE_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\Course::count();')
case "$COURSE_COUNT" in
    ''|*[!0-9]*) echo "Could not determine course count; refusing to seed." >&2; exit 1 ;;
esac

if [ "$COURSE_COUNT" -eq 0 ]; then
    echo "Empty curriculum detected. Running initial KotobaNest seed..."
    php artisan db:seed --force
    touch "$MARKER"
else
    echo "Existing curriculum detected ($COURSE_COUNT courses). Preserving admin edits."
fi
