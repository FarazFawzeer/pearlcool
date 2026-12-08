# Pearlcool Billing

Small web app for **Pearlcool Solutions** (AC repair & installation) to make
**invoices, quotations and warranty cards** and share them as PDF (WhatsApp, email, print).
Works on phone and desktop and can be added to the phone home screen like an app.

Built with Laravel 12, Blade, Bootstrap 5 (trimmed) and dompdf. No Node needed on the server.

## Features

- Invoice / Quotation / Warranty card in the original Pearlcool PDF layout (logo, Billed To, items, total, bank details, Thank You)
- Automatic numbers: `INV-0013`, `QT-0005`, `WC-0003` … (prefix and next number editable in Settings)
- Line items as **Price × Qty** (with unit, e.g. "12 Meter") or **Fixed amount** (prints "-")
- Price list of common jobs, added in one tap
- Discount and advance paid (printed only when used)
- Quotation → Invoice, Invoice → Warranty card, Duplicate
- Warranty end dates calculated from the years (default 1 yr unit, 5 yr compressor)
- Customers saved automatically with suggestions while typing
- Share PDF straight to WhatsApp from the phone

## Run locally

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
# create an empty MySQL database "pearlcool", then:
php artisan migrate --seed
npm run build
php artisan serve
```

Open http://127.0.0.1:8000 and sign in with the owner login from
`database/seeders/DatabaseSeeder.php`, then change the email and password in **Settings**.

Tests: `php artisan test`

## Deploy to cPanel (shared hosting)

Needs PHP **8.2+** with the `pdo_mysql`, `mbstring`, `gd` and `dom` extensions.

1. On your PC: `composer install --no-dev --optimize-autoloader` and `npm run build`.
2. Zip the whole project **without** `node_modules` (keep `vendor` and `public/build`).
3. In cPanel → File Manager, upload and extract it to a folder **outside** `public_html`, e.g. `/home/USER/pearlcool`.
4. Point the domain/sub-domain document root to `/home/USER/pearlcool/public`
   (cPanel → Domains → manage → Document Root).
   If you can't change it, copy the contents of `public/` into `public_html/` and in `public_html/index.php`
   change the two `__DIR__.'/../` paths to `__DIR__.'/../pearlcool/`.
5. cPanel → MySQL Databases: create a database + user, give the user all privileges.
6. Copy `.env.example` to `.env` and set:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain
   DB_DATABASE=...   DB_USERNAME=...   DB_PASSWORD=...
   ```
7. cPanel → Terminal (or SSH), in the project folder:
   ```
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
   No terminal? Import the tables with phpMyAdmin from a local `mysqldump`, and copy your local `APP_KEY` into `.env`.
8. Make sure `storage/` and `bootstrap/cache/` are writable (755 / 775).
9. Turn on **SSL** (cPanel → SSL/TLS Status → AutoSSL). HTTPS is needed for "Add to Home screen" as an app.

### Install on the phone

- **Android (Chrome):** open the site → menu ⋮ → *Add to Home screen* / *Install app*.
- **iPhone (Safari):** Share → *Add to Home Screen*.

## Where things are

| What | Where |
| --- | --- |
| Routes | `routes/web.php` |
| Create / edit / PDF logic | `app/Http/Controllers/DocumentController.php` |
| Numbering, settings defaults (bank, phones…) | `app/Models/Document.php`, `app/Models/Setting.php` |
| PDF layout | `resources/views/pdf/document.blade.php` |
| Screens | `resources/views/` |
| Styles / script | `resources/scss/`, `resources/js/app.js` |
| Logo sources | `resources/brand/` (PDF uses `public/images/logo-pdf.png`) |
# pearlcool
