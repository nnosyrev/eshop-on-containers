#!/bin/sh
set -e

composer install

# Clear configurations to avoid caching issues in development
echo "Clearing configurations..."
# TODO: !!!
#php artisan config:clear
#php artisan route:clear
#php artisan view:clear

supervisord

# Run the default command (e.g., php-fpm or bash)
exec "$@"
