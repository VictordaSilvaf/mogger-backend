# Mogger API

Laravel API for Mogger (Medidor de Aura). Replaces Supabase Auth, PostgREST, Edge Functions, Realtime, and Storage.

Requires **PHP 8.5+**, **Bun**, **Docker**, and a coverage driver such as [Xdebug](https://xdebug.org/docs/install).

## Quick start (Docker)

```bash
cp .env.example .env
php artisan key:generate

docker compose up --build
```

App: [http://localhost:8080](http://localhost:8080)  
Health: [http://localhost:8080/api/v1/health](http://localhost:8080/api/v1/health) → `{ "ok": true }`  
Horizon (local only): [http://localhost:8080/horizon](http://localhost:8080/horizon)  
Mailpit: [http://localhost:8025](http://localhost:8025)

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan test --compact
```

## Local (without Docker)

```bash
composer setup
composer dev
```

`composer dev` starts the HTTP server, Horizon, Pail, and Vite.

## Tests

```bash
composer test
```

- `composer test:unit` — Pest with 100% coverage
- `composer test:types` — PHPStan (max)
- `composer test:lint` — Pint + Rector + frontend format check

## Production (Docker)

1. Copy the production env template and fill secrets:

```bash
cp .env.production.example .env
php artisan key:generate --show   # paste into APP_KEY=
```

Required at minimum: `APP_KEY`, `DB_PASSWORD`, and (with the default AI driver) `OPENAI_API_KEY`.  
For media uploads set R2 (`MEDIA_DISK=r2`) or another S3-compatible disk.

2. Build and start FrankenPHP + Horizon + scheduler + Postgres + Redis:

```bash
RUN_MIGRATIONS=true composer docker:prod
```

Equivalent:

```bash
docker compose -f docker-compose.prod.yml up --build -d
```

3. Verify:

```bash
curl -fsS "http://localhost:${APP_PORT:-80}/up"
curl -fsS "http://localhost:${APP_PORT:-80}/api/v1/health"
docker compose -f docker-compose.prod.yml ps
```

Notes:

- Migrations run only in the `app` container (`CONTAINER_ROLE=app`) when `RUN_MIGRATIONS=true`
- Postgres/Redis ports are not published
- Image includes `ffmpeg` for future frame extraction
- Default aura driver in compose is `openai` (`MOGGER_AURA_AI_DRIVER`)

## Stack

- Laravel 13 / PHP 8.5 / FrankenPHP
- Postgres 17 + Redis 7
- Horizon queues: `high`, `analysis`, `push`, `default`
- Pest 5
- Aura AI drivers: `MOGGER_AURA_AI_DRIVER=stub|http|openai` (swap without changing the job)
