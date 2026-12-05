# شامة — Shamh website & dashboard

Bilingual (Arabic default / English) website for **Shamh Spa for Women**, with a custom dashboard that controls every text, image, section, service, setting and SEO field. Booking requests are saved, notified in the dashboard and by email, then handed to WhatsApp.

- Spec: `D:\laragon\www\shamh\docs\superpowers\specs\2026-12-05-shamh-laravel-site-design.md`
- Approved design mockups: `D:\laragon\www\shamh\mockups\`

## Stack

Laravel 13 · PHP 8.3 · MySQL 8 · Livewire 4 + Alpine (dashboard only) · Tailwind CSS v4 (dashboard only) · plain CSS/JS for the public site · spatie/laravel-translatable · spatie/laravel-permission · intervention/image (WebP).

## Local setup

```bash
composer install
npm install
cp .env.example .env        # then fill DB_*, ADMIN_* and MAIL_* (see below)
php artisan key:generate
php artisan migrate --seed  # settings, roles, first admin, all site content
php artisan storage:link
npm run build
```

Sign in at `/admin` (the path can be changed in **Settings → Sign-in page**) with `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env`.

## Email (cPanel mailbox)

Sending details live **only** in `.env`. The dashboard stores just the addresses that receive requests (**Settings → Email & notifications**), with a "Send test email" button.

1. In cPanel → **Email Accounts**, create a mailbox, e.g. `noreply@your-domain.com`.
2. Open **Connect Devices** for that mailbox to see the outgoing server and port.
3. Put them in `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtps            # port 465 (SSL). For port 587 use MAIL_SCHEME=null
MAIL_HOST=mail.your-domain.com
MAIL_PORT=465
MAIL_USERNAME=noreply@your-domain.com
MAIL_PASSWORD=the-mailbox-password
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="شامة"
```

Then run `php artisan config:clear` (or `config:cache` again) and press "Send test email" in the dashboard. If the test lands in spam, enable **SPF** and **DKIM** in cPanel → **Email Deliverability**.

Emails are sent after the visitor's page has responded, so no queue worker is needed (works on shared hosting). If sending fails, the request is still saved, the error is shown on the dashboard home and in the activity log.

## Deploying

1. Upload the project; point the domain's document root to `public/`.
2. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, database and mail details.
3. Run:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
   (Run `php artisan db:seed --force` once on a fresh database.)
4. Build assets locally with `npm run build` and upload `public/build` if the server has no Node.
5. In Google Search Console, add `https://your-domain/sitemap.xml`.

Changing the sign-in path or the password-reset switch clears the route cache automatically.

Behind Cloudflare (or any reverse proxy) set `TRUSTED_PROXIES=*` in `.env`; otherwise every visitor looks like the proxy's IP and they share the 5-requests-per-minute booking limit.

## Updating the live site

After every `git pull` on the server, run:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

`optimize:clear` throws away caches built with an older `.env`. Always (re)build the caches **after** `.env` and `APP_KEY` are final.

Livewire's script is served as a static file from `public/vendor/livewire` (committed to the repo), so the dashboard works even if the route cache and `APP_KEY` ever disagree. `composer update` re-publishes it automatically.

## Performance

- Public pages are served from a full-page cache (`App\Http\Middleware\CachePage`), flushed automatically on every dashboard save (`SiteContentChanged` → `FlushSiteCache`). Switch: Settings → Performance, or `PAGE_CACHE_ENABLED=false`.
- Uploaded images become WebP at 480/960/1600 px with `srcset`; the main image is preloaded.
- Fonts are self-hosted (`@fontsource`), only the chosen family is loaded.
- `public/.htaccess` adds compression and long cache headers for hashed assets.

## Tests

```bash
php artisan test
```

## Where things are

| Area | Location |
|---|---|
| Site routes (ar + `/en`) | `routes/web.php` |
| Dashboard routes | `routes/admin.php` (prefix `/dashboard`) |
| Page section schemas (what each section's editor shows) | `config/sections.php` |
| Default settings | `database/seeders/SettingsSeeder.php` |
| Initial content (from the mockups) | `database/seeders/ContentSeeder.php` |
| Site views | `resources/views/site` |
| Dashboard screens | `app/Livewire/Admin`, `resources/views/livewire/admin` |
| Dashboard design system (toast, toggle, modal, table, fields) | `resources/views/components/admin`, `resources/css/admin.css`, `resources/js/admin.js` |
