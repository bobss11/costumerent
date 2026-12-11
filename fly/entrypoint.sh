#!/usr/bin/env bash
# CostumeRent container entrypoint for Fly.io.
# Prepares the SQLite database, caches config, runs migrations + seed, then
# serves the app on the port Fly provides (defaults to 8080).
set -euo pipefail

export LANG=C.UTF-8
export LC_ALL=C.UTF-8

PORT="${PORT:-8080}"
DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"

# Ensure the SQLite database file exists (on the mounted volume if configured).
mkdir -p "$(dirname "$DB_FILE")"
touch "$DB_FILE"

# Generate an app key at runtime if one was not provided as a secret.
if [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force
fi

# Clear any stale cached config/routes/views, then warm them for production.
php artisan optimize:clear || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Apply schema and seed demo data (idempotent for a fresh volume).
php artisan migrate --force --seed || php artisan migrate --force || true

# Serve. For a demo single-instance app, the built-in server is sufficient.
exec php artisan serve --host 0.0.0.0 --port "$PORT"
