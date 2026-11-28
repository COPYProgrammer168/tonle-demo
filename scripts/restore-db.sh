#!/bin/sh
# Restore a PostgreSQL dump produced by scripts/backup-db.sh.
#
# Usage:
#   sh scripts/restore-db.sh backups/tonle_verde-20260101T000000Z.sql.gz
#
# The dump is created with --clean --if-exists, so it drops and recreates the
# existing objects before loading. TARGET THE CORRECT DATABASE.
set -e

DUMP="${1:?Usage: sh scripts/restore-db.sh <dump.sql.gz | dump.sql>}"

if [ ! -f "$DUMP" ]; then
  echo "ERROR: dump not found: $DUMP" >&2
  exit 1
fi

if [ -n "${DB_URL:-}" ]; then
  CONN="$DB_URL"
else
  : "${DB_HOST:?DB_HOST is not set}"
  : "${DB_DATABASE:?DB_DATABASE is not set}"
  : "${DB_USERNAME:?DB_USERNAME is not set}"
  : "${DB_PASSWORD:?DB_PASSWORD is not set}"
  CONN="host=${DB_HOST} port=${DB_PORT:-5432} dbname=${DB_DATABASE} user=${DB_USERNAME} password=${DB_PASSWORD} sslmode=${DB_SSLMODE:-prefer}"
fi

echo "Restoring $DUMP into ${DB_DATABASE:-$DB_URL} ..."

case "$DUMP" in
  *.gz)
    if [ -n "${DB_URL:-}" ]; then
      gunzip -c "$DUMP" | psql "$CONN"
    else
      PGPASSWORD="$DB_PASSWORD" gunzip -c "$DUMP" | psql \
        --host "$DB_HOST" --port "${DB_PORT:-5432}" \
        --username "$DB_USERNAME" --dbname "$DB_DATABASE" \
        --sslmode "${DB_SSLMODE:-prefer}"
    fi
    ;;
  *)
    if [ -n "${DB_URL:-}" ]; then
      psql "$CONN" -f "$DUMP"
    else
      PGPASSWORD="$DB_PASSWORD" psql \
        --host "$DB_HOST" --port "${DB_PORT:-5432}" \
        --username "$DB_USERNAME" --dbname "$DB_DATABASE" \
        --sslmode "${DB_SSLMODE:-prefer}" -f "$DUMP"
    fi
    ;;
esac

echo "Restore complete."