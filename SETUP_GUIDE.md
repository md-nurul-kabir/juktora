# Setup guide

## Requirements

- PHP **8.4+** with `gd` (WebP support), `fileinfo`, `exif`, `mbstring`, `intl`, `pdo_mysql` or `pdo_sqlite`
- Composer 2, Node.js 20+ and npm
- MySQL 8 with `utf8mb4` / `utf8mb4_unicode_ci` (production) — SQLite is fine for local development

## Local development

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite          # SQLite (default in .env.example)
php artisan migrate:fresh --seed
php artisan storage:link
php artisan site:doctor                  # checks symlink, permissions, GD, PHP limits, APP_URL
npm run build                            # or `npm run dev` in a second terminal
php artisan serve                        # http://localhost:8000
```

`APP_URL` must match the URL you open (default `http://localhost:8000`) because image URLs are built from it.

Demo accounts (local/testing only, password `password`): `admin@juktora.com` (everything) and `editor@juktora.com` (content + inquiries, no Settings/Appearance/Users).

## Production checklist (juktora.com)

1. **Back up the database and `storage/app/public` before migrating an existing installation.** The conversion migration drops the old garment/buying-house tables (products, product categories, carousel slides, banners, home sections, post categories, post↔client links) and their uploaded files, copies `contact_messages` into `inquiries`, and wraps existing text into `{"en": …}` JSON. It is not reversible.
2. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://juktora.com`, MySQL credentials, `SANCTUM_STATEFUL_DOMAINS=juktora.com,www.juktora.com`, `SESSION_DOMAIN=.juktora.com`, mail settings (below), and once: `ADMIN_EMAIL` / `ADMIN_PASSWORD` (≥ 12 characters).
3. Deploy:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan db:seed --force          # idempotent: fills missing defaults, never overwrites edits
   php artisan storage:link
   php artisan optimize
   php artisan site:doctor
   ```
4. Remove `ADMIN_PASSWORD` from `.env` after the first admin exists, sign in at `/admin`, review Settings → Contact/Email/SEO and upload the logo.

## Mail

Two emails are sent for every inquiry: the admin notification (English, to Settings → Contact → *Inquiry notification email*) and the visitor's thank-you email in the visitor's language. Sending failures are logged and recorded on the inquiry (`auto_reply_status`), they never block the submission. Use **Settings → Email → Send test email** to verify.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com        # or your mail host
MAIL_PORT=587
MAIL_USERNAME=…
MAIL_PASSWORD=…                 # Gmail requires an App Password (Google account → Security → App passwords)
MAIL_FROM_ADDRESS="hello@juktora.com"
MAIL_FROM_NAME="Juktora Technologies"
```

For better deliverability use a domain mailbox (e.g. `hello@juktora.com`) and publish SPF and DKIM DNS records for juktora.com. During development `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log` (or `storage/logs/mail.log` with `MAIL_LOG_CHANNEL=mail`).

## Queue

`QUEUE_CONNECTION=sync` (default) sends emails during the request — no worker needed. To send in the background, set `QUEUE_CONNECTION=database` and run a worker (`php artisan queue:work --tries=3`, e.g. under Supervisor). With a queue, `auto_reply_status=sent` means "queued".

## Uploads: PHP, nginx and hosting limits

Images are uploaded one file per request (max 5 MB each; logo/favicon/social image 2 MB; SVG 200 KB; max 12 images per project), so only the single-file limit matters:

```ini
; php.ini
upload_max_filesize = 8M
post_max_size = 12M
max_file_uploads = 20
memory_limit = 256M      ; the image processor raises this to 512M while decoding large photos
```

```nginx
# nginx server block
client_max_body_size 12m;
location /storage/ { try_files $uri =404; expires 30d; }
```

Shared hosting: set the limits in `.user.ini` or the hosting panel's PHP settings; point the document root at `public/`; if symlinks are not allowed, ask the host to enable them (or create `public/storage` from the panel) — `php artisan site:doctor` tells you whether `public/storage` works. Large/odd images are rejected with friendly JSON errors (never an HTML error page), and `php artisan media:prune --dry-run` lists orphaned files (run without `--dry-run` to delete them).

## Tests

```bash
php artisan test                  # Pest: API, uploads, emails, i18n, SEO, migrations, permissions
npm test                          # Vitest: components, theme, i18n, router, admin UI
npm run test:coverage             # Vitest coverage report
npm run e2e:prepare               # fresh database/e2e.sqlite + fixtures + build
npm run e2e                       # Playwright (Chromium) against php -S on :8010
php tests/fixtures/images/make.php    # regenerate upload fixtures
php tests/fixtures/make-theme-palettes.php   # regenerate the shared palette fixture
./vendor/bin/pint --test
```

## Useful commands

| Command | Purpose |
|---|---|
| `php artisan site:doctor` | Environment check for uploads and URLs (exit code 1 on failure) |
| `php artisan media:prune [--dry-run]` | Remove files no record references |
| `php artisan db:seed` | Idempotent defaults (services, plans, FAQ, pages, settings) |
| `php artisan optimize:clear` | Clear cached config/routes/views after changing `.env` |
