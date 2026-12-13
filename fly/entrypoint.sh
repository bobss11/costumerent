#!/usr/bin/env bash
# CostumeRent container entrypoint for Fly.io.
# Guarantees an APP_KEY, builds a complete SQLite schema (recovering from an
# incomplete/stale volume), seeds demo data once, then serves the app.
#
# We deliberately do NOT cache views/config here: in a container with a mounted
# volume those caches are fragile (they caused the earlier "valid cache path"
# error). Blade compiles views on demand into storage/framework/views.
set -euo pipefail

export LANG=C.UTF-8
export LC_ALL=C.UTF-8

PORT="${PORT:-8080}"
DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"

# Writable runtime dirs MUST exist before any artisan command touches Blade.
mkdir -p \
    "$(dirname "$DB_FILE")" \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache
chmod -R 777 storage bootstrap/cache || true
touch "$DB_FILE"

[ -f .env ] || touch .env

# --- APP_KEY: the crash in EncryptCookies means the key must be valid. --------
# If Fly provided APP_KEY as a secret, use it. Otherwise generate one, persist
# it to .env AND export it so the running PHP process definitely sees it.
if [ -n "${APP_KEY:-}" ]; then
    # Keep .env in sync with the secret so every artisan call agrees.
    if grep -q '^APP_KEY=' .env; then
        sed -i "s|^APP_KEY=.*|APP_KEY=${APP_KEY}|" .env
    else
        echo "APP_KEY=${APP_KEY}" >> .env
    fi
else
    if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
        php artisan key:generate --force
    fi
    # Export the key from .env into the environment for this process.
    APP_KEY="$(grep '^APP_KEY=' .env | head -n1 | cut -d= -f2-)"
    export APP_KEY
fi

# Always run against the live environment; never a stale baked cache.
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# --- Schema: recover from an incomplete/stale volume. -------------------------
# Check whether the core tables already exist. If the schema is incomplete
# (e.g. a half-migrated volume from an earlier failed boot), rebuild it fresh.
SCHEMA_OK="$(php artisan tinker --execute='
try {
    \Illuminate\Support\Facades\Schema::hasTable("users")
        && \Illuminate\Support\Facades\Schema::hasTable("costumes")
        && \Illuminate\Support\Facades\Schema::hasTable("rentals")
        ? print("OK") : print("NO");
} catch (\Throwable $e) { print("NO"); }
' 2>/dev/null | tail -n1)"

if echo "$SCHEMA_OK" | grep -q "OK"; then
    php artisan migrate --force || true
else
    echo "[entrypoint] schema incomplete — rebuilding database fresh."
    php artisan migrate:fresh --force --seed
fi

# Seed if the database is empty (covers the migrate --force path above).
USER_COUNT="$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1 | tr -dc '0-9')"
if [ -z "$USER_COUNT" ] || [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force || true
fi

exec php artisan serve --host 0.0.0.0 --port "$PORT"
