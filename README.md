# Tonle Verde Group

> **Fictional demo project.** Tonle Verde Group is not a real company. This site is a portfolio demonstration and is not affiliated with any real organization. All names, projects, people, awards and contact details are invented.

A bilingual (English / Khmer) marketing and content site for a fictional Cambodian real-estate and construction group, with a database-backed public site and a protected admin panel.

## Overview

- **Brand:** Tonle Verde Group, founded 2006 in Phnom Penh.
- **Subsidiaries:** Verde Homes, Verde Construction, Verde Investment.
- **Tagline:** “Building communities, growing together.”
- **Public pages:** Home, About, Businesses, Projects, CSR, News, Careers, Contact.
- **Admin panel:** `/admin` with dashboard, CRUD and application review.

## Tech stack

- Laravel 12 (PHP 8.3+)
- Blade templates
- Tailwind CSS v4 (Vite)
- Alpine.js
- SQLite for local development; PostgreSQL-compatible for production
- Laravel feature tests (PHPUnit)

## Features

- Responsive, sticky header with an Alpine mobile drawer.
- Full-width hero with a crossfading image slideshow and reduced-motion support.
- EN/KM localization with session persistence, `?lang=` support and hreflang. Fonts are self-hosted via Fontsource: **Playfair Display** + **Noto Serif Khmer** for display, **Inter** + **Kantumruy Pro** for sub-text, **Inter** + **Noto Sans Khmer** for body.
- Database-backed projects (filter/search), news (pagination) and careers (filters).
- Job applications with PDF/DOCX CV upload, validation and private storage.
- Admin authentication + `admin` role middleware.
- Admin CRUD for jobs, projects and news; application status workflow and CV download.
- SEO: per-page titles/descriptions, Open Graph, Twitter cards, canonical, hreflang, `sitemap.xml`, `robots.txt`.
- Accessibility: skip link, focus-visible rings, ARIA labels/current, lazy-loaded media, missing-image fallbacks.
- Custom 404 and 500 pages.
- Scroll-reveal animations with reduced-motion support.

## Getting started

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

On Windows, create the SQLite file first if it does not exist:

```powershell
New-Item -ItemType File -Path database\database.sqlite
```

The local database is seeded with 8 projects, 6 news posts, 5 job openings and a demo admin.

## Demo admin

- **URL:** `/admin`
- **Email:** `admin@tonleverdeg.example`
- **Password:** `ChangeMe123!`

The account is created by `Database\Seeders\AdminUserSeeder` with the `admin` role. Change the password before any real deployment.

## Database

The demo uses SQLite by default (`database/database.sqlite`). The schema is PostgreSQL-compatible. To switch:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tonle_verde
DB_USERNAME=postgres
DB_PASSWORD=...
```

Then run:

```bash
php artisan migrate:fresh --seed
```

## Tests

```bash
php artisan test
```

Feature tests cover the job application form (validation, CV upload, storage) and admin access control (guest redirect, non-admin 403, dashboard, CRUD, status updates).

## Deployment to Vercel

This repo is prepared for **Vercel** with the community `vercel-php` runtime.

Files included:

- `vercel.json` — build command, PHP function, rewrites, security headers.
- `api/index.php` — serverless entrypoint that boots Laravel via `public/index.php`.
- `.vercelignore` — keeps the upload small.

### 1. Push to Git

```bash
git init
git add .
git commit -m "Tonle Verde Group demo"
git branch -M main
git remote add origin https://github.com/<your-user>/tonle-verde-group.git
git push -u origin main
```

### 2. Create a Vercel Postgres database

In the Vercel dashboard, add a **Postgres** database (Vercel Postgres or Neon) and attach it to the project. Serverless filesystems are read-only, so a managed database is required for production.

### 3. Import the repository

- Framework preset: **Other**
- Build command: taken from `vercel.json`
- Output directory: `public`
- Runtime: `vercel-php@0.7.0` (update the version in `vercel.json` if Vercel requires a newer release)

### 4. Production environment variables

```env
APP_NAME="Tonle Verde Group"
APP_ENV=production
APP_KEY=base64:REPLACE_WITH_KEY_GENERATE_OUTPUT
APP_DEBUG=false
APP_URL=https://your-project.vercel.app
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_MAINTENANCE_DRIVER=file

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=pgsql
DB_HOST=your-postgres-host
DB_PORT=5432
DB_DATABASE=your-database
DB_USERNAME=your-user
DB_PASSWORD=your-password

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database

FILESYSTEM_DISK=vercel
MAIL_MAILER=log
```

Generate `APP_KEY` locally with:

```bash
php artisan key:generate --show
```

### 5. Build and cache commands

`vercel.json` runs these during the build:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

### Vercel notes

- Uploaded CVs are stored on the `vercel` disk rooted at `/tmp/tonle-verde-storage`. `/tmp` is ephemeral per instance; use S3-compatible object storage for durable uploads.
- Update the `Sitemap:` domain in `public/robots.txt` to match your production `APP_URL`.
- `storage:link` exposes `storage/app/public`; keep public uploads out of the repository.
- Rebuild after changing production environment variables because config is cached.
- The `vercel-php` runtime version may need updating; check the current Vercel PHP runtime documentation.

## Project structure

```
app/Http/Controllers        Public + admin controllers
app/Models                  Project, News, Job, JobApplication, ContactMessage
database/migrations         Schema
database/seeders            Demo content + admin user
lang/en, lang/km            Bilingual copy
resources/views             Blade layouts, components, pages, admin, errors
routes/web.php              Public, auth and admin routes
vercel.json, api/index.php  Vercel deployment
```

## Fictional notice

This is a demonstration project. Tonle Verde Group, its subsidiaries, projects, staff, awards and contact information are fictional. No real company logos, photographs or copy are used.

Hero photography is royalty-free from [Unsplash](https://unsplash.com) and stored locally in `public/images/`.# tonle-demo
