#!/bin/sh
set -e

composer install --no-dev --optimize-autoloader --no-interaction --no-progress --prefer-dist

php bin/console doctrine:migrations:migrate --allow-no-migration --no-interaction

php bin/console cache:clear

supervisord

# Run the default command
exec "$@"
