#!/bin/sh

set -e

if [ ! -f "vendor/autoload.php" ]; then
  if [ "$APP_ENV" = "prod" ]; then
    composer install --no-interaction --no-dev --optimize-autoloader --no-scripts
  else
    composer install --no-interaction
  fi
fi

if [ "$APP_ENV" = "prod" ]; then
  echo "Running production setup..."
  php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration
  php bin/console cache:clear
  php bin/console cache:warmup
fi

if [ "$APP_ENV" = "dev" ]; then
  echo "Running dev setup..."
  php bin/console cache:warmup
fi

echo "Starting PHP-FPM..."
exec "$@"