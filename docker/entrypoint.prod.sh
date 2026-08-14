#!/bin/sh
set -eu

cd /app

role="${CONTAINER_ROLE:-app}"

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY is required in production." >&2
    exit 1
fi

if [ "${DB_CONNECTION:-pgsql}" = "pgsql" ]; then
    echo "Waiting for Postgres at ${DB_HOST:-postgres}:${DB_PORT:-5432}..."
    i=0
    until php -r 'try { new PDO(sprintf("pgsql:host=%s;port=%s;dbname=%s", getenv("DB_HOST") ?: "postgres", getenv("DB_PORT") ?: "5432", getenv("DB_DATABASE") ?: "mogger"), getenv("DB_USERNAME") ?: "mogger", getenv("DB_PASSWORD") ?: ""); exit(0); } catch (Throwable) { exit(1); }' \
        >/dev/null 2>&1; do
        i=$((i + 1))
        if [ "$i" -ge 60 ]; then
            echo "Postgres did not become ready in time." >&2
            exit 1
        fi
        sleep 1
    done
fi

php artisan storage:link --force --no-interaction >/dev/null 2>&1 || true

if [ "${RUN_MIGRATIONS:-false}" = "true" ] && [ "$role" = "app" ]; then
    php artisan migrate --force --no-interaction
fi

php artisan optimize --no-interaction

exec "$@"
