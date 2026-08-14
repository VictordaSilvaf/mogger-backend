# syntax=docker/dockerfile:1

FROM oven/bun:1.3 AS frontend

WORKDIR /app

COPY package.json bun.lock ./
RUN bun install --frozen-lockfile

COPY vite.config.ts ./
COPY resources ./resources
COPY public ./public

RUN bun run build

FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

FROM dunglas/frankenphp:1-php8.5 AS base

WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        curl \
        ffmpeg \
        procps \
    && install-php-extensions \
        pcntl \
        posix \
        sockets \
        pdo_pgsql \
        redis \
        intl \
        bcmath \
        gd \
        zip \
        opcache \
    && rm -rf /var/lib/apt/lists/*

COPY docker/Caddyfile /etc/caddy/Caddyfile

ENV SERVER_NAME=:80 \
    CADDY_GLOBAL_OPTIONS="auto_https off"

EXPOSE 80

FROM base AS development

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php.dev.ini /usr/local/etc/php/conf.d/99-mogger.ini
COPY docker/entrypoint.dev.sh /usr/local/bin/entrypoint

RUN install-php-extensions xdebug \
    && chmod +x /usr/local/bin/entrypoint

ENV XDEBUG_MODE=off

ENTRYPOINT ["/usr/local/bin/entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

FROM base AS production

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

COPY docker/php.ini /usr/local/etc/php/conf.d/99-mogger.ini
COPY docker/entrypoint.prod.sh /usr/local/bin/entrypoint

COPY --from=vendor /app /app
COPY --from=frontend /app/public/build /app/public/build

RUN chmod +x /usr/local/bin/entrypoint \
    && mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache /data /config \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp

USER www-data

ENTRYPOINT ["/usr/local/bin/entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
