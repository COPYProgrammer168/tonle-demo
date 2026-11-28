#!/bin/sh
# Back up the production PostgreSQL database (Render or any managed Postgres).
#
# Usage (from your machine, with the production DB env vars exported):
#   export DB_HOST=... DB_PORT=5432 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...
#   export DB_SSLMODE=require
#   sh scripts/backup-db.sh
#
# Or pass a single connection string:
#   DB_URL="postgresql://user:pass@host:5432/db?sslmode=require" sh scripts/backup-db.sh
#
# Output: backups/tonle_verde-<UTC timestamp>.sql.gz  (override with BACKUP_DIR)
set -e

OUT_DIR="${BACKUP_DIR:-backups}"
mkdir -p "$OUT_DIR"

TS=$(date -u +%Y%m%dT%H%M%SZ)
OUT="$OUT_DIR/tonle_verde-$TS.sql.gz"

if [ -n "${DB_URL:-}" ]; then
  CONN="$DB_URL"
else
  : "${DB_HOST:?DB_HOST is not set}"
  : "${DB_DATABASE:?DB_DATABASE is not set}"
  : "${DB_USERNAME:?DB_USERNAME is not set}"
  : "${DB_PASSWORD:?DB_PASSWORD is not set}"
  CONN="host=${DB_HOST} port=${DB_PORT:-5432} dbname=${DB_DATABASE} user=${DB_USERNAME} password=${DB_PASSWORD} sslmode=${DB_SSLMODE:-prefer}"
fi

echo "Dumping database to $OUT ..."
if [ -n "${DB_URL:-}" ]; then
  pg_dump "$CONN" --format=plain --no-owner --no-privilege --clean --if-exists | gzip > "$OUT"
else
  PGPASSWORD="$DB_PASSWORD" pg_dump \
    --host "$DB_HOST" --port "${DB_PORT:-5432}" \
    --username "$DB_USERNAME" --dbname "$DB_DATABASE" \
    --format=plain --no-owner --no-privilege --clean --if-exists \
    --sslmode "${DB_SSLMODE:-prefer}" | gzip > "$OUT"
fi

echo "Done: $OUT ($(du -h "$OUT" | cut -f1))"
echo "Keep this file OUTSIDE the container (download it or push to S3); Render's disk is ephemeral."