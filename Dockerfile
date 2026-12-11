# syntax=docker/dockerfile:1
#
# CostumeRent — Laravel 13 on Fly.io.
# Frontend is CDN-based (Tailwind + Alpine), so no Node/Vite build is needed.
# The UTF-8 locale is set explicitly to avoid "source sequence is illegal/
# malformed utf-8" errors when PHP/Composer process non-ASCII content.

FROM php:8.4-cli-bookworm

# UTF-8 locale everywhere (the fix for the malformed-utf8 build error).
ENV LANG=C.UTF-8 \
    LC_ALL=C.UTF-8 \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_NO_INTERACTION=1

# System deps + PHP extensions Laravel needs.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libpng-dev libonig-dev sqlite3 libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_sqlite pdo_mysql zip gd bcmath \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer (copied from the official image).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install PHP dependencies first (better layer caching).
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --no-progress

# Application code.
COPY . .

# Finish composer (run scripts now that artisan exists) and optimize autoloader.
RUN composer install --no-dev --prefer-dist --no-progress --optimize-autoloader

# Ensure writable dirs + a place for the SQLite DB exist.
RUN mkdir -p storage/framework/{sessions,views,cache/data} bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache

COPY fly/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
