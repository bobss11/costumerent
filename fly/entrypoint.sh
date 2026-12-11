#!/usr/bin/env bash
# CostumeRent container entrypoint for Fly.io.
# Prepares the SQLite database, ensures an APP_KEY exists, runs migrations
# (seeding only on a fresh database), then serves the app.
#
# NOTE: we deliberately do NOT run `view:cache`/`config:cache` here. In a
# container with a mounted volume those caches are fragile and were the cause
# of "InvalidArgumentException: Please provide a valid cache path". Blade
# compiles views on demand into storage/framework/views instead.
set -euo pipefail

export LANG=C.UTF-8
export LC_ALL=C.UTF-8

PORT="${PORT:-8080}"
DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"

# Ensure the SQLite database file exists (on the mounted volume if configured).
mkdir -p "$(dirname "$DB_FILE")"
touch "$DB_FILE"

# Writable runtime dirs MUST exist before any artisan command touches Blade.
mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache
chmod -R 777 storage bootstrap/cache || true

# Ensure there is a usable .env so artisan key:generate can persist a key.
[ -f .env ] || touch .env

# Guarantee an APP_KEY. Prefer the Fly secret; otherwise generate & persist one.
if [ -z "${APP_KEY:-}" ] && ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --force
fi

# Drop any cached config/routes/views that may have shipped in the image so the
# app always runs against the live environment and compiles views fresh.
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true
php artisan cache:clear || true

# Apply schema. Seed ONLY when the database has no users yet, so restarts don't
# fail on the non-idempotent seeder.
php artisan migrate --force
USER_COUNT="$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1 | tr -dc '0-9')"
if [ -z "$USER_COUNT" ] || [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force || true
fi

# Serve. For a demo single-instance app, the built-in server is sufficient.
exec php artisan serve --host 0.0.0.0 --port "$PORT"
