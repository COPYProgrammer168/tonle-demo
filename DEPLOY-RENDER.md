# Deploying Tonle Verde Group to Render (Docker)

Render has **no native PHP runtime**, so this app runs as a **Docker web service**
built from the repo `Dockerfile`. The container serves Laravel through FrankenPHP
(Caddy) on `0.0.0.0:$PORT`.

> Free web services use an **ephemeral filesystem** and **spin down after ~15 min
> idle** (≈1 min cold start). Do not store uploads on the container disk — use
> object storage (S3-compatible). Pre-deploy commands are only available on paid
> instances, so migrations run from the container entrypoint instead.

---

## 1. Create the service

1. Push the repo to GitHub (see §7).
2. In Render: **New → Web Service** → connect the repo.
3. Settings:
   - **Language:** `Docker`
   - **Region:** `Singapore`
   - **Instance type:** `Free`
   - **Root directory:** *(empty)*
   - **Health check path:** `/up`
   - **Auto-deploy:** `Yes`
4. Render reads `render.yaml` (Blueprint) if present; otherwise set the fields above
   manually. The Dockerfile path is `./Dockerfile`.

## 2. Production environment variables

Add these in the Render dashboard (**Environment → Environment Variables**).
Fixed values are already in `render.yaml`; the rest are marked *secret* and must be
entered by you (`sync: false`).

| Key | Value / notes |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | **secret** — `base64:...` from `php artisan key:generate --show` (see §3) |
| `APP_URL` | **secret** — e.g. `https://tonle-verde-group.onrender.com` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `FILESYSTEM_DISK` | `s3` |
| `DB_CONNECTION` | `pgsql` |
| `DB_SSLMODE` | `require` |
| `DB_HOST` | **secret** — external PostgreSQL host |
| `DB_PORT` | **secret** — `5432` |
| `DB_DATABASE` | **secret** |
| `DB_USERNAME` | **secret** |
| `DB_PASSWORD` | **secret** |
| `AWS_ACCESS_KEY_ID` | **secret** |
| `AWS_SECRET_ACCESS_KEY` | **secret** |
| `AWS_DEFAULT_REGION` | **secret** — e.g. `auto` for Cloudflare R2 |
| `AWS_BUCKET` | **secret** — bucket name |
| `AWS_ENDPOINT` | **secret** — e.g. `https://<account>.r2.cloudflarestorage.com` |
| `AWS_USE_PATH_STYLE_ENDPOINT` | **secret** — `true` for R2/Supabase |
| `RUN_MIGRATIONS` | `true` (runs `php artisan migrate --force` on boot) |
| `SEED_DEMO` | **secret/optional** — `true` only on the very first deploy |

Never commit `.env` or any secret. `.gitignore` already excludes `.env*`.

## 3. Generate `APP_KEY`

Laravel needs the `base64:` format, so **do not** use Render's `generateValue`.

```bash
php artisan key:generate --show
# copy the output (base64:...) into APP_KEY
```

## 4. External PostgreSQL database

Render free services do not include a database. Create one:

- **Render Postgres**, **Neon**, **Supabase**, or **RDS**.
- Copy the **external** connection details into `DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD`.
- Set `DB_SSLMODE=require` (most managed providers require TLS).
- **Neon:** also set `DATABASE_URL_UNPOOLED` (the connection URL whose host has
  **no** `-pooler`). The entrypoint uses it for migrations because Neon's pooled
  (PgBouncer transaction-mode) endpoint aborts multi-statement migrations with
  `SQLSTATE[25P02] ... current transaction is aborted`. App runtime can stay on
  the pooled `DB_HOST`.
- Migrations run automatically on deploy (`RUN_MIGRATIONS=true`). To run them
  manually from your machine against production:

```bash
DB_CONNECTION=pgsql DB_HOST=... DB_PORT=5432 DB_DATABASE=... \
DB_USERNAME=... DB_PASSWORD=... DB_SSLMODE=require \
php artisan migrate --force
```

## 5. Object storage (CVs + public uploads)

CVs are **private**; public images use public URLs. Use an S3-compatible service
(Cloudflare R2 or Supabase Storage):

1. Create a bucket.
2. Add the `AWS_*` env vars above. For R2 set `AWS_DEFAULT_REGION=auto`,
   `AWS_USE_PATH_STYLE_ENDPOINT=true` and `AWS_ENDPOINT=https://<account>.r2.cloudflarestorage.com`.
3. CVs are stored on the configured disk (`FILESYSTEM_DISK=s3`) and downloaded by
   the admin through a streamed response — no public URL, no `storage:link`.
4. Permanent seed images live in `public/images/` (committed) and are served
   directly by Caddy — no symlink required.

> Note: admin-uploaded *public* images are written to `public/uploads/` on the
> container disk, which is ephemeral on the free plan. For durable public uploads,
> front the app with a persistent disk (paid) or move those uploads to the S3 disk.

## 6. Deploy & smoke test

Trigger a deploy (auto-deploy on push, or **Manual Deploy → Deploy latest commit**).

Post-deploy checklist:

- [ ] `GET /up` returns `200`.
- [ ] Homepage loads: hero slideshow, self-hosted fonts, assets from `/build`.
- [ ] Language switch (EN ⇄ KM) works and persists.
- [ ] Theme toggle works.
- [ ] Careers → apply form accepts a PDF/DOCX CV and stores it on the S3 disk.
- [ ] Admin login at `/admin` works and the session persists across reloads.
- [ ] `/robots.txt` and the noindex meta are present; the fictional-demo disclaimer shows in the footer.

## 7. Git

```bash
git add .
git commit -m "Deploy to Render (Docker)"
git push
```

## 8. Populate the database (SQLite → Postgres)

The local demo data lives in `database/database.sqlite` (not shipped in the image).
Copy it into the Neon/Render database from your machine:

```bash
# Use the UNPOOLED URL (host WITHOUT "-pooler").
php artisan tonle:sqlite-to-pgsql --backup --url="postgresql://...@<host>/neondb?sslmode=require"
```

This copies rows (users, projects, news, job openings, page sections, …) and resets
the id sequences. `--truncate` clears the target tables first; `--backup` also writes
a copy of the SQLite file to `backups/`.

Alternatively, let Render seed fresh demo content: set `SEED_DEMO=true` for one
deploy (the entrypoint seeds only when the DB is empty), then set it back to `false`.

## 9. Backups & restore (PostgreSQL)

Render's **free** Postgres has **no automatic backups**. Use the included scripts
(`pg_dump` / `psql`) from your machine or a scheduled job. The dump is written to
`backups/` (gitignored) — keep it **outside** the container (Render's disk is
ephemeral); download it or push it to your S3 bucket.

**Back up:**

```bash
# Requires postgresql-client (pg_dump). Use the production DB env vars.
export DB_HOST=... DB_PORT=5432 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...
export DB_SSLMODE=require
sh scripts/backup-db.sh
# -> backups/tonle_verde-<UTC timestamp>.sql.gz
```

Or with a single URL:

```bash
DB_URL="postgresql://user:pass@host:5432/db?sslmode=require" sh scripts/backup-db.sh
```

**Restore** (the dump is created with `--clean --if-exists`, so it replaces the
existing objects — target the correct database):

```bash
export DB_HOST=... DB_PORT=5432 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...
export DB_SSLMODE=require
sh scripts/restore-db.sh backups/tonle_verde-20260101T000000Z.sql.gz
```

**Automate (optional):** run `backup-db.sh` from a nightly `cron` on your machine,
or a paid Render Cron Job. Retain several days of dumps.

**Also back up object storage:** CVs and public uploads live in the S3-compatible
bucket, which Render does not back up. Enable versioning/lifecycle rules on the
bucket (R2/Supabase) or replicate to a second bucket.

## 10. Logs & troubleshooting

- **Logs:** Render dashboard → the service → **Logs** (or `render logs`).
- **"No open ports detected"** — the server is not listening on `0.0.0.0:$PORT`.
  The Caddyfile uses `:{$PORT:80}` and the entrypoint runs `frankenphp run`; confirm
  `PORT` is set (Render injects it) and the container reaches the `exec frankenphp` line.
- **"No application encryption key has been specified."** — `APP_KEY` is missing or
  malformed. Set it to the `base64:...` output of `php artisan key:generate --show`.
- **500 after deploy** — read the logs; usually a DB env var is wrong/unset
  (`DB_HOST`, `DB_PASSWORD`, `DB_SSLMODE`) or migrations failed. Fix the env var and
  redeploy (config is **not** cached, so no rebuild is needed for env changes).
- **`SQLSTATE[25P02] ... current transaction is aborted` during migrations** — you are
  migrating through Neon's pooled endpoint. Set `DATABASE_URL_UNPOOLED` (host without
  `-pooler`) and redeploy; the entrypoint uses it for `php artisan migrate`.
- **Slow first request** — the free service was asleep; the first request wakes it
  (≈1 min). Subsequent requests are fast.