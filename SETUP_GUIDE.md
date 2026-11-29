# Setup guide

## Requirements

- PHP 8.4.1 or newer with the Laravel-required extensions
- Composer
- Node.js and npm
- MySQL with `utf8mb4` support, or the configured development database

## Install

```powershell
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
```

Configure the database and `SANCTUM_STATEFUL_DOMAINS` in `.env`, then run:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
```

For local development, run `php artisan serve` and `npm run dev` in separate terminals. The main site and admin SPA are served by Laravel.

## Tests

```powershell
php artisan test
npm test
npm run build
```

The default local/test seeder creates demo content and admin/editor accounts. Their initial password is `password`; change both passwords and account emails before production. Never use demo data or credentials on a public deployment.

Public product images, post covers, inline article images, category art, slide images, banners, page heroes, and setting images are stored on Laravel's `public` disk. Run `php artisan storage:link` after installing.
