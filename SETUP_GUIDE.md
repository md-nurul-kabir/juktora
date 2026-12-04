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

## Production checklist (juktora.tech)

1. **Domain and HTTPS.** Point `juktora.tech` and `www.juktora.tech` at the server (A records, or the host's nameservers) and turn on an SSL certificate for both. Before you share the link anywhere, check that https://juktora.tech opens on mobile data.
2. **Back up the database and `storage/app/public` before migrating an existing installation.** The conversion migration drops the old garment/buying-house tables (products, product categories, carousel slides, banners, home sections, post categories, post↔client links) and their uploaded files, copies `contact_messages` into `inquiries`, and wraps existing text into `{"en": …}` JSON. It is not reversible.
3. `.env` on the server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://juktora.tech`, MySQL credentials, `SANCTUM_STATEFUL_DOMAINS=juktora.tech,www.juktora.tech`, `SESSION_DOMAIN=.juktora.tech`, mail settings (below), and once: `ADMIN_EMAIL` / `ADMIN_PASSWORD` (≥ 12 characters).
4. **Upload without local files.** The document root must be `public/`. Never put `.env`, `prod.env` or `site.zip` in a folder the web can reach, and leave out `public/*.zip`, `bd_knitwears` and `database/*.sqlite`: anything inside `public/` can be downloaded by anyone.
5. Deploy:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan db:seed --force          # idempotent: fills missing defaults, never overwrites edits
   php artisan storage:link
   php artisan optimize
   php artisan site:doctor
   ```
6. Remove `ADMIN_PASSWORD` from `.env` after the first admin exists, sign in at `/admin`, review Settings → Contact/Email/SEO and upload the logo.

`site:doctor` fails in production if `APP_URL` is not https, debug is on, or the sign-in (`SANCTUM_STATEFUL_DOMAINS`) or cookie (`SESSION_DOMAIN`) domain does not match `APP_URL`. A mismatch there does not show an error page: admin sign-in just stops working.

## Moving to juktora.com later

Everything that shows the domain follows `APP_URL`: page links, the sitemap, SEO tags, emails, image URLs and example addresses such as yourhotel.juktora.tech. Moving is a settings change, not a code change.

1. Register `juktora.com`, point it and `www.juktora.com` at the same server, and add an SSL certificate for both.
2. In `.env`: `APP_URL=https://juktora.com`, `SANCTUM_STATEFUL_DOMAINS=juktora.com,www.juktora.com`, `SESSION_DOMAIN=.juktora.com`, and a sender on the new domain (`MAIL_FROM_ADDRESS="hello@juktora.com"`, with SPF and DKIM records for juktora.com).
3. Run `php artisan optimize:clear && php artisan optimize`, then `php artisan site:doctor`.
4. Keep `juktora.tech` and redirect it permanently (301) to the same page on juktora.com, so old links, posts and search results keep working.

   nginx (a separate server block for the old domain):
   ```nginx
   server {
       listen 443 ssl;
       server_name juktora.tech www.juktora.tech;
       # ssl_certificate / ssl_certificate_key for juktora.tech
       return 301 https://juktora.com$request_uri;
   }
   ```
   Apache or cPanel (`public/.htaccess`, directly after `RewriteEngine On`):
   ```apache
   RewriteCond %{HTTP_HOST} ^(www\.)?juktora\.tech$ [NC]
   RewriteRule ^ https://juktora.com%{REQUEST_URI} [R=301,L]
   ```
5. In Google Search Console, add juktora.com and use **Change of address** from juktora.tech. Update the address on the Facebook and LinkedIn pages, email signatures and printed material.
6. Admins sign in again once; their old sign-in belonged to juktora.tech.

## Mail

Two emails are sent for every inquiry: the admin notification (English, to Settings → Contact → *Inquiry notification email*) and the visitor's thank-you email in the visitor's language. Sending failures are logged and recorded on the inquiry (`auto_reply_status`), they never block the submission. Use **Settings → Email → Send test email** to verify.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com        # or your mail host
MAIL_PORT=587
MAIL_USERNAME=…
MAIL_PASSWORD=…                 # Gmail requires an App Password (Google account → Security → App passwords)
MAIL_FROM_ADDRESS="hello@juktora.tech"
MAIL_FROM_NAME="Juktora Technologies"
```

For better deliverability use a domain mailbox (e.g. `hello@juktora.tech`) and publish SPF and DKIM DNS records for juktora.tech. With Gmail SMTP, send from the Gmail address itself: Gmail replaces a From address it cannot verify. During development `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log` (or `storage/logs/mail.log` with `MAIL_LOG_CHANNEL=mail`).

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
