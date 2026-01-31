# Dockerfile for Laravel (PHP 8.3) with Composer and Node

FROM php:8.3-fpm

# Install system deps
RUN apt update && apt install -y \
    git \
    curl \
    libpq-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    zip \
    unzip \
    gnupg \
    ca-certificates \
    sudo \
    locales \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_pgsql zip bcmath mbstring exif pcntl

# Install and enable intl (ICU)
RUN apt-get update && apt-get install -y libicu-dev \
    && docker-php-ext-install intl \
    && docker-php-ext-enable intl gd zip bcmath mbstring exif pcntl pdo_pgsql

# Install redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Install composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Create system user for Composer
ARG USER=laravel
ARG UID=1000
RUN useradd -G www-data,root -u ${UID} -d /home/${USER} ${USER} && \
    mkdir -p /home/${USER}/.composer && \
    chown -R ${USER}:${USER} /home/${USER}

# No Node.js/PNPM required (assets served via CDN). If you need to build assets locally, re-add Node installation here.

# Application workdir
WORKDIR /var/www/sissuprimentos

# Copy only composer files first for better cache handling
COPY composer.json composer.lock* /var/www/sissuprimentos/

# Install PHP dependencies
RUN composer install --no-interaction --no-plugins --no-scripts --prefer-dist || true

# Copy app
COPY . /var/www/sissuprimentos
COPY docker/scripts/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Composer install proper and optimize
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Ensure pdo_pgsql is enabled
RUN docker-php-ext-enable pdo_pgsql || true

# Install JS deps and build (optional in CI step)
# No JS build step; the app uses CDN for front-end assets.

# Fix permissions
RUN chown -R www-data:www-data /var/www/sissuprimentos/storage /var/www/sissuprimentos/vendor /var/www/sissuprimentos/bootstrap/cache

USER www-data

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
