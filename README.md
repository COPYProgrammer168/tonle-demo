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

## Deployment to Render (Docker)

This repo is prepared for **Render** as a **Docker web service** (Render has no native PHP runtime). The container is built from the `Dockerfile` (Node build stage + `dunglas/frankenphp` PHP 8.3 stage) and served by Caddy on `0.0.0.0:$PORT`.

Files included:

- `Dockerfile` — multi-stage build (assets + PHP runtime).
- `Caddyfile` — site address `:{$PORT:80}`, static + `php_server`.
- `.dockerignore` — keeps `.env`, `vendor`, `node_modules` and build output out of the image.
- `docker/entrypoint.sh` — validates `APP_KEY`/`DB_HOST`, optional migrate/seed, then runs FrankenPHP.
- `render.yaml` — Blueprint (free web service, Singapore, health check `/up`).

Full step-by-step instructions, the production environment-variable checklist, database/storage setup, smoke tests and troubleshooting are in **[DEPLOY-RENDER.md](DEPLOY-RENDER.md)**.

Quick start:

```bash
# 1. Generate an APP_KEY (base64: format — do NOT use generateValue)
php artisan key:generate --show

# 2. Push to GitHub, then in Render: New → Web Service → Docker
#    Region: Singapore · Instance: Free · Health check: /up

# 3. Add the secret env vars in the dashboard (see DEPLOY-RENDER.md)
```

## Project structure

```
app/Http/Controllers        Public + admin controllers
app/Models                  Project, News, Job, JobApplication, ContactMessage
database/migrations         Schema
database/seeders            Demo content + admin user
lang/en, lang/km            Bilingual copy
resources/views             Blade layouts, components, pages, admin, errors
routes/web.php              Public, auth and admin routes
Dockerfile, Caddyfile, render.yaml  Render (Docker) deployment
```

## Fictional notice

This is a demonstration project. Tonle Verde Group, its subsidiaries, projects, staff, awards and contact information are fictional. No real company logos, photographs or copy are used.

Hero photography is royalty-free from [Unsplash](https://unsplash.com) and stored locally in `public/images/`.# tonle-demo
