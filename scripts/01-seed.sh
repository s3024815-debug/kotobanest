#!/usr/bin/env bash
cd /var/www/html

# Important: do not run the full curriculum seed on every deploy.
# The full seeders use updateOrCreate for curriculum slots and can overwrite
# lesson content edited from the admin panel. Only run them on an empty DB.
COURSE_COUNT=$(php artisan tinker --execute="echo \\App\\Models\\Course::count();" 2>/dev/null | tail -1)

if [ "${COURSE_COUNT:-0}" -eq "0" ] 2>/dev/null; then
    echo "Empty database detected. Running initial KotobaNest seed..."
    php artisan db:seed --force
else
    echo "Existing curriculum detected ($COURSE_COUNT courses). Preserving admin-edited lessons."
    echo "Applying only the structured learning upgrade (assignments, lesson enrichment, final exam questions)..."
    php artisan db:seed --class=StructuredLearningUpgradeSeeder --force
fi
