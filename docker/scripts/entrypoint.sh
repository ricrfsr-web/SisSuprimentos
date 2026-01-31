#!/usr/bin/env bash
set -e

# Entrypoint to ensure vendor and node_modules installed, run any necessary startup steps

if [ -f "/var/www/sissuprimentos/composer.json" ] && [ ! -d "/var/www/sissuprimentos/vendor" ]; then
    echo "Installing composer dependencies (first run)"
    composer install --no-interaction --prefer-dist
fi

# Assets are served via CDN; skip node install/build by default.

# Ensure storage permissions
chown -R www-data:www-data /var/www/sissuprimentos/storage /var/www/sissuprimentos/bootstrap/cache || true

# Run PHP-FPM
exec php-fpm
