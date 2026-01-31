#!/usr/bin/env bash
set -e

# Usage: ./docker/scripts/setup.sh
# Run necessary setup: composer install, npm install, build, migrations, storage link

if [ -f "/var/www/sissuprimentos/composer.json" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist
else
    echo "No composer.json found - skipping composer install"
fi

if [ -f "/var/www/sissuprimentos/package.json" ]; then
    echo "Warning: project uses CDN assets; package.json detected. Consider building assets with Node if needed. Skipping by default."
else
    echo "No package.json found - skipping Node install and build (using CDN assets)"
fi

# Generate key
php artisan key:generate || true

# Storage link
php artisan storage:link || true

# Ensure permissions
chown -R www-data:www-data storage bootstrap/cache || true

# Run migrations (retry while database isn't ready yet)
MAX_TRIES=10
TRY=0
until php artisan migrate --seed --force; do
    TRY=$((TRY+1))
    if [ "$TRY" -ge "$MAX_TRIES" ]; then
        echo "Migrations failed after $MAX_TRIES attempts; aborting."
        break
    fi
    echo "Migration attempt $TRY failed; retrying in 3s..."
    sleep 3
done

echo "Setup finished"