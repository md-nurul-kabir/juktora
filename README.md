# Juktora Technologies — company & portfolio website

**Built on Logic. Driven by Progress** · [juktora.tech](https://juktora.tech)

Bilingual (English / বাংলা) company website with an admin panel: services, portfolio ("Our Work") with image galleries, team, pricing, CMS pages, FAQs, inquiries with automatic emails, and a themeable design system.

## Stack

Laravel 13 · PHP 8.4+ · MySQL (utf8mb4) or SQLite · Sanctum SPA auth · spatie/laravel-permission, -data, -translatable · Intervention Image (GD) · Vue 3 + Vite + Vue Router + Pinia + vue-i18n · Tailwind CSS 3 · Pest, Vitest, Playwright.

## Highlights

- **English default, Bengali at `/bn/…`** — UI strings in `resources/js/locales`, content in JSON translatable columns with English fallback, localized server-side SEO (`hreflang`, `og:locale`, sitemap alternates).
- **Appearance** — 8 presets or any custom colour; the palette is generated identically in PHP and JS and applied to the public site, admin and emails.
- **Robust uploads** — real-image validation, EXIF orientation fix and metadata stripping, downscaling, thumbnails, sanitised SVG logos, one file per request for galleries.
- **Inquiries** — "Tell us what you want to build" brief, admin notification + visitor thank-you email in the visitor's language, CSV export.

## Quick start

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite            # or configure MySQL in .env
php artisan migrate:fresh --seed
php artisan storage:link
php artisan site:doctor
npm run build && php artisan serve        # http://localhost:8000
```

Admin: `http://localhost:8000/admin` (local demo accounts below).

> **Security:** in `local`/`testing` the seeder creates `admin@juktora.com` and `editor@juktora.com` with the password **`password`**. These are never created in production — there, set `ADMIN_EMAIL` and `ADMIN_PASSWORD` (≥ 12 characters) before `php artisan db:seed`. Never deploy demo credentials.

See **[SETUP_GUIDE.md](SETUP_GUIDE.md)** for production, mail, queue, PHP/nginx limits and testing; `docs/DECISIONS.md` for design decisions; `docs/CONTENT.md` for all seeded text (Bengali needs native review).

## Tests

```bash
php artisan test        # Pest (backend)
npm test                # Vitest (frontend)
npm run e2e:prepare && npm run e2e   # Playwright (end to end)
```
