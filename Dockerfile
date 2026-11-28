# syntax=docker/dockerfile:1

# ----------------------------------------------------------------------------
# Stage 1 — build the front-end assets (Vite/Tailwind) with Node.
# ----------------------------------------------------------------------------
FROM node:22-bookworm-slim AS node

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build


# ----------------------------------------------------------------------------
# Stage 2 — PHP runtime (FrankenPHP) with the extensions Laravel needs.
# PHP 8.4: the lockfile resolves Symfony 8.1 packages that require PHP >= 8.4.1
# (composer.json allows ^8.2, so 8.4 is compatible).
# ----------------------------------------------------------------------------
FROM dunglas/frankenphp:1-php8.4-bookworm AS app

# Extensions required by the app (intl, zip, pdo_pgsql/pgsql, gd, opcache, exif).
RUN install-php-extensions intl zip pdo_pgsql pgsql gd opcache exif

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install PHP dependencies first (better layer caching). No scripts yet: the
# app is booted later, after the source is copied in.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts \
        --optimize-autoloader --prefer-dist

# Application source (node_modules, vendor, .env and build output are excluded
# via .dockerignore — the image must never contain .env).
COPY . .

# Authoritative autoloader + safe, non-config caches only. Config is NEVER
# cached at build time; it is resolved from the runtime environment.
RUN composer dump-autoload --no-dev --classmap-authoritative \
        && php artisan event:cache \
        && php artisan view:cache

# Bring in the compiled assets produced by the Node stage.
COPY --from=node /app/public/build /app/public/build

# FrankenPHP / Caddy configuration and the container entrypoint.
COPY Caddyfile /etc/frankenphp/Caddyfile
COPY docker/entrypoint.sh /app/docker/entrypoint.sh

# Writable runtime directories + permissions for the unprivileged user.
RUN chmod +x /app/docker/entrypoint.sh \
        && mkdir -p storage/framework/cache/data storage/framework/sessions \
                   storage/framework/views storage/logs bootstrap/cache \
        && chown -R www-data:www-data storage bootstrap/cache

# The image ships /usr/local/bin/frankenphp with the cap_net_bind_service file
# capability. Render runs with capabilities dropped (no_new_privs), and the
# kernel refuses to exec a capability-bearing binary -> "Operation not permitted".
# We listen on the high $PORT, so the capability is unnecessary: strip it.
RUN setcap -r /usr/local/bin/frankenphp || true

# Caddy/FrankenPHP state dirs must be writable by the runtime user.
RUN mkdir -p /config/caddy /data/caddy \
        && chown -R www-data:www-data /config/caddy /data/caddy

USER www-data

EXPOSE 80

ENTRYPOINT ["/app/docker/entrypoint.sh"]