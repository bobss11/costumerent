#!/usr/bin/env bash
# CostumeRent container entrypoint for Fly.io.
# Prepares the SQLite database, ensures an APP_KEY exists, runs migrations
# (seeding only on a fresh database), caches config, then serves the app.
set -euo pipefail

export LANG=C.UTF-8
export LC_ALL=C.UTF-8

PORT="${PORT:-8080}"
DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"

# Ensure the SQLite database file exists (on the mounted volume if configured).
mkdir -p "$(dirname "$DB_FILE")"
touch "$DB_FILE"

# Writable runtime dirs (the mounted volume starts empty).
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

# Ensure there is a usable .env so artisan key:generate can persist a key.
[ -f .env ] || touch .env

# Guarantee an APP_KEY. Prefer the Fly secret; otherwise generate and persist
# one into .env BEFORE any config caching so encryption works.
if [ -z "${APP_KEY:-}" ]; then
    if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
        php artisan key:generate --force
    fi
fi

# Always start from a clean cache (the image may ship a stale one).
php artisan optimize:clear || true

# Apply schema first. Seed ONLY when the database has no users yet, so restarts
# don't fail on the non-idempotent seeder.
php artisan migrate --force
NEEDS_SEED="$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1 | tr -dc '0-9')"
if [ -z "$NEEDS_SEED" ] || [ "$NEEDS_SEED" = "0" ]; then
    php artisan db:seed --force || true
fi

# Warm production caches now that the key, config, and schema are ready.
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Serve. For a demo single-instance app, the built-in server is sufficient.
exec php artisan serve --host 0.0.0.0 --port "$PORT"
