#!/bin/sh
set -e

# (a) Fail fast on missing required configuration.
if [ -z "${APP_KEY:-}" ]; then
  echo "ERROR: APP_KEY is not set. Generate one with 'php artisan key:generate --show' and add it to your environment." >&2
  exit 1
fi

if [ -z "${DB_HOST:-}" ]; then
  echo "ERROR: DB_HOST is not set. Configure the PostgreSQL host in your environment." >&2
  exit 1
fi

# (b) Optional migrations (a single free instance => no concurrency problem).
#     Use the UNPOOLED Neon endpoint for DDL when available: the pooled
#     (PgBouncer transaction-mode) endpoint aborts multi-statement migrations
#     with "current transaction is aborted".
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  echo "Running migrations..."
  if [ -n "${DATABASE_URL_UNPOOLED:-}" ]; then
    DB_URL="$DATABASE_URL_UNPOOLED" php artisan migrate --force
  else
    php artisan migrate --force
  fi
fi

# (c) Optional demo seed — ONLY when the database is empty, so redeploys never
#     duplicate data.
if [ "${SEED_DEMO:-false}" = "true" ]; then
  IS_EMPTY=$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    try {
      $empty = Illuminate\Support\Facades\Schema::hasTable("users")
        && App\Models\User::query()->count() === 0;
      echo $empty ? "1" : "0";
    } catch (Throwable $e) {
      echo "0";
    }
  ')
  if [ "$IS_EMPTY" = "1" ]; then
    echo "Seeding demo data (empty database)..."
    php artisan db:seed --force
  else
    echo "Demo seed skipped (database is not empty)."
  fi
fi

# (d) Never run config:cache and never rely on storage:link.

# (e) Serve on all interfaces on $PORT.
exec frankenphp run --config /etc/frankenphp/Caddyfile