#!/bin/sh
set -e

composer install --no-interaction

php bin/console cache:clear

supervisord

# Run the default command (e.g., php-fpm or bash)
exec "$@"
