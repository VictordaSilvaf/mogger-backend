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
Swagger: [http://localhost:8080/api/documentation](http://localhost:8080/api/documentation)  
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

## Production

```bash
DB_PASSWORD='…' RUN_MIGRATIONS=true composer docker:prod
```

Runs FrankenPHP, Horizon, scheduler, Postgres, and Redis.

## Stack

- Laravel 13 / PHP 8.5 / FrankenPHP
- Postgres 17 + Redis 7
- Horizon queues: `high`, `analysis`, `push`, `default`
- Pest 5
