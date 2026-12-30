# Borderless Priority Tours — Installation & Deployment Guide

This guide covers complete local development, production server deployment, and **cPanel shared hosting deployment (main domain, subdomain, or domain directory — with or without SSH access)** for the **Borderless Priority Tours** Laravel 12 web application.

---

## 0. Quick cPanel Upload Checklist (Main Domain, Subdomain, or Domain Directory)

This build is pre-configured to serve images, fonts, CSS, and JavaScript identically on **any** cPanel topology without requiring `php artisan storage:link` or SSH:

1. **Upload the project files** (excluding `node_modules/` and `.git/`) into your target folder:
   - Main domain (`https://yourdomain.com`): upload inside `/home/cpaneluser/public_html/` (or keep outside `public_html` and point the domain Document Root to `/home/cpaneluser/borderless/public`).
   - Subdomain (`https://tours.yourdomain.com`): upload inside your subdomain root folder (e.g. `/home/cpaneluser/tours.yourdomain.com/` or `/home/cpaneluser/public_html/tours/`).
   - Domain directory (`https://yourdomain.com/tours/`): upload inside `/home/cpaneluser/public_html/tours/`.
   - **Ensure hidden dotfiles are uploaded** (especially `.htaccess` and `public/.htaccess`) and confirm `public/media/seed/` (all deterministic `.webp` files) and `public/build/` are present.
2. **Import the ready-to-use database** in **cPanel → phpMyAdmin**:
   - Create a MySQL database and user (with ALL PRIVILEGES).
   - Import `database/borderless_production.sql` (contains all seeded content with deterministic `seed/<slug>.webp` paths matching `public/media/seed/`, with test accounts removed).
3. **Configure `.env`**:
   - Copy `.env.production.example` to `.env` and fill in `APP_URL`, `APP_KEY` (a 32-byte `base64:...` key), `DB_*`, and `MAIL_*` values.
   - Do **not** leave `bootstrap/cache/config.php` or `bootstrap/cache/routes-v7.php` from another environment.
4. **Create your production administrator** (via cPanel Terminal / SSH):
   ```bash
   php artisan borderless:create-admin --name="Super Admin" --email="Ops@borderlessptours.com" --role=super_admin
   ```
   *(Verify images immediately at `https://your-site-url/media/seed/iceland.webp` — should return HTTP 200 `image/webp`.)*

---

## 1. Server Requirements

- **PHP:** `8.2` or newer (`8.2` or `8.3` recommended)
- **Database:** MySQL `8.0+` or MariaDB `10.6+`
- **Web Server:** Apache `2.4+` (with `mod_rewrite` enabled) or Nginx `1.20+`
- **Node.js in Production?** **Not required.** Compiled production CSS, JavaScript, and variable web fonts are pre-built into `public/build/`. Node.js (`20+`) is only required when modifying frontend source files (`resources/css` or `resources/js`).

### Required PHP Extensions

Ensure the following standard PHP extensions are enabled in PHP Selector / MultiPHP INI Editor:

- `bcmath` or standard math support
- `ctype`
- `curl`
- `dom` / `xml`
- `exif` (recommended for camera orientation normalization on uploads)
- `fileinfo`
- `gd` (required — all uploaded images are verified, resized, and re-encoded via GD)
- `intl`
- `json`
- `mbstring`
- `openssl`
- `pdo` and `pdo_mysql`
- `tokenizer`
- `zip`

---

## 2. Standard Installation (Local / VPS / Cloud with SSH & Composer)

### Step 1: Clone or Copy the Application Files

Place the project files in your web directory (for example `/var/www/borderless` or `c:\laragon\www\borderless`).

### Step 2: Install PHP Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

*(For local development where you want PHPUnit tests available, omit `--no-dev`.)*

### Step 3: Create the MySQL Database

Create a UTF-8 (`utf8mb4_unicode_ci`) MySQL/MariaDB database and database user:

```sql
CREATE DATABASE borderless CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 4: Configure the Environment File (`.env`)

Copy `.env.example` to `.env` and update your production settings:

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` carefully:

```dotenv
APP_NAME="Borderless Priority Tours"
APP_ENV=production
APP_KEY=base64:...generated_by_artisan...
APP_DEBUG=false
APP_URL=https://borderlessptours.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD="your_strong_db_password"

FILESYSTEM_DISK=public
SESSION_DRIVER=database
CACHE_STORE=file
QUEUE_CONNECTION=sync

WHATSAPP_DEFAULT_COUNTRY_CODE=234
```

> **Security Warning:** Never set `APP_DEBUG=true` on a public production server, and never commit or expose `.env` publicly.

### Step 5: Run Migrations, Seed Initial Content & Link Storage

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
```

> Note: In `APP_ENV=production`, `DatabaseSeeder` seeds roles/permissions, editable legal page templates, and initial catalogue content, and **automatically skips** development test accounts.

### Step 6: Create Your Production Super Administrator

Run the built-in interactive Artisan command:

```bash
php artisan borderless:create-admin --name="Borderless Super Admin" --email="Ops@borderlessptours.com" --role=super_admin
```

You will be prompted securely for a strong password (or pass `--password="..."`).

### Step 7: File & Folder Permissions (Linux)

Ensure `storage/` and `bootstrap/cache/` are writable by the web server user:

```bash
chmod -R 775 storage bootstrap/cache
```

### Step 8: Cache Configuration for Maximum Performance

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 3. Deploying on cPanel Shared Hosting (Without SSH or Node.js)

Many cPanel accounts do not provide SSH, Composer, or Node.js. Follow this tested method to deploy cleanly using only **cPanel File Manager**, **MySQL® Databases**, and **phpMyAdmin**.

### Step A: Prepare the Deployment Archive Locally

On your local computer before uploading:

1. Run `composer install --no-dev --optimize-autoloader` so `vendor/` is production-ready.
2. Run `npm run build` so `public/build/` contains minified CSS, JS, and fonts (already included in this repository).
3. Delete `bootstrap/cache/*.php` (if any cached local paths exist).
4. Export your seeded local database (`borderless.sql`) **or** prepare to run migrations via cPanel Terminal / temporary setup route.
   - *Tip:* Exporting your freshly migrated & seeded database from phpMyAdmin/HeidiSQL (`mysqldump -uroot borderless > borderless_initial.sql`) is the fastest zero-SSH way to load all 27 tables and seeded media references on cPanel. Remember to delete any `@borderlessptours.test` demo users in phpMyAdmin immediately after import!
5. Compress the project folder into `borderless-deploy.zip` (exclude `node_modules/` and `.git/` to keep the upload small).

### Step B: Create Database & User in cPanel

1. Open **cPanel → MySQL® Databases** (or **Database Wizard**).
2. Create a database (e.g. `cpaneluser_borderless`).
3. Create a database user with a strong password.
4. Assign the user to the database with **ALL PRIVILEGES**.
5. Open **cPanel → phpMyAdmin**, select `cpaneluser_borderless`, and **Import** your `borderless_initial.sql` (if not running `php artisan migrate` via cPanel Terminal).

### Step C: Set PHP Version & Extensions in cPanel

1. Open **cPanel → MultiPHP Manager** (or **Select PHP Version**).
2. Select **PHP 8.2** or **PHP 8.3** for your domain.
3. Verify `gd`, `fileinfo`, `intl`, `mbstring`, `pdo_mysql`, `exif`, `curl`, `openssl`, and `zip` are ticked.
4. Set `upload_max_filesize = 16M` and `post_max_size = 20M` so multi-image tour galleries upload smoothly.

### Step D: Upload Files & Point the Domain Document Root to `public/`

#### Option 1 — Recommended (Addon Domain / Subdomain / Main Domain with Editable Root)

1. Upload and extract `borderless-deploy.zip` into `/home/cpaneluser/borderless_app/` (**outside** `public_html` so `.env`, `storage/`, and `vendor/` are completely unreachable from the web).
2. Open **cPanel → Domains** and set the domain's **Document Root** to:
   ```text
   /home/cpaneluser/borderless_app/public
   ```
3. Copy `.env.example` to `/home/cpaneluser/borderless_app/.env` in cPanel File Manager ("Show Hidden Files" enabled) and fill in `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` (keep a freshly generated 32-byte `base64:...` key), `APP_URL=https://yourdomain.com`, and your cPanel `DB_*` credentials.

#### Option 2 — Primary cPanel Domain Where `public_html` Cannot Be Changed

If your host locks the primary domain root to `/home/cpaneluser/public_html`:

1. Extract the application into `/home/cpaneluser/borderless_app/` (above `public_html`).
2. Copy the **contents** of `/home/cpaneluser/borderless_app/public/` (`index.php`, `.htaccess`, `build/`, `images/`, `favicon.svg`, etc.) into `/home/cpaneluser/public_html/`.
3. Edit `/home/cpaneluser/public_html/index.php` so the three paths point to `../borderless_app`:
   ```php
   if (file_exists($maintenance = __DIR__.'/../borderless_app/storage/framework/maintenance.php')) {
       require $maintenance;
   }

   require __DIR__.'/../borderless_app/vendor/autoload.php';

   $app = require_once __DIR__.'/../borderless_app/bootstrap/app.php';
   ```
4. Add these two lines to `/home/cpaneluser/borderless_app/.env` so uploaded images are written directly into `public_html/storage` without needing a Linux symlink (`php artisan storage:link`):
   ```dotenv
   MEDIA_PATH=/home/cpaneluser/public_html/storage
   MEDIA_URL=https://yourdomain.com/storage
   ```
   *(Also copy `storage/app/public/*` into `/home/cpaneluser/public_html/storage/` so seeded images appear immediately!)*
5. Verify `/home/cpaneluser/borderless_app/storage` and `/home/cpaneluser/borderless_app/bootstrap/cache` have `0755` or `0775` permissions.

---

## 4. Configuring Email Notifications (SMTP)

Every public enquiry form (Tour Booking, Visa Assistance, Flight Quotation, Private Transfer, Borderless Priority Care Medical Tourism, and Contact Form) saves to the database first and then sends an email notification to the **Notification Email** configured in **Admin → Website Settings** (default `Enquiry@borderlessptours.com`).

Update `.env` with your cPanel / Microsoft 365 / Google Workspace / transactional SMTP credentials:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=mail.borderlessptours.com
MAIL_PORT=587
MAIL_USERNAME="noreply@borderlessptours.com"
MAIL_PASSWORD="your_mailbox_password"
MAIL_FROM_ADDRESS="noreply@borderlessptours.com"
MAIL_FROM_NAME="Borderless Priority Tours"
```

> Even if SMTP credentials are temporarily unreachable, form submissions **never fail for the customer** — enquiries are always safely stored in MySQL and immediately visible in `/admin`.

---

## 5. Recompiling Frontend Assets (Optional — Developers Only)

If you modify Blade Tailwind classes, `resources/css/*`, or `resources/js/*` on a development machine:

```bash
npm install
npm run build
```

Commit or upload the updated `public/build/` directory to your server.

---

## 6. Third-Party Configuration Notes

- **WhatsApp Click-to-Chat:** Configured in **Admin → Website Settings** (`WhatsApp Number` and contextual message templates for Tours, Visas, Medical Tourism, Private Transfers, Flights, and Contact). No paid API key is required.
- **Google Maps Embed:** Contact page renders an embedded map for `41 Osolo Way, Ajao Estate, Lagos, Nigeria` out of the box. You can paste a custom Google Maps iframe `src` URL anytime in **Admin → Company Information → Google Maps embed URL**.
- **Google Analytics / Search Console (Optional):** Enter your Measurement ID (`G-XXXXXXX`) or verification meta code in **Admin → SEO Settings**.

---

## 7. Troubleshooting Common Issues

| Symptom | Cause & Fix |
| --- | --- |
| **500 Server Error right after upload** | Check `storage/logs/laravel.log`. Usually `.env` is missing, `APP_KEY` is blank, or `storage/` and `bootstrap/cache/` are not writable (`755`/`775`). |
| **Uploaded / seeded images return 404** | Either `php artisan storage:link` has not been run, or your cPanel disables symlinks. Set `MEDIA_PATH` and `MEDIA_URL` in `.env` (see Section 3, Step D, Option 2). |
| **Subpages (`/tours`, `/admin`) return 404 on Apache** | Confirm `public/.htaccess` was uploaded (hidden dotfiles must be copied) and Apache `AllowOverride All` / `mod_rewrite` is active. |
| **CSS/JS styles missing** | Ensure `public/build/manifest.json` and `public/build/assets/*` were uploaded intact and `public/hot` does **not** exist. |
| **Image upload fails on large camera photos** | Ensure PHP `gd` extension is enabled and raise `upload_max_filesize` (`16M`) and `memory_limit` (`256M+`) in cPanel MultiPHP INI Editor. |

---

## 8. Updating the Application Safely

1. Put the site in maintenance mode (if SSH is available): `php artisan down`
2. Upload updated application files (**do not overwrite** your production `.env` or `storage/app/public/`).
3. Run `composer install --no-dev --optimize-autoloader` (or upload updated `vendor/`).
4. Run `php artisan migrate --force`
5. Clear & rebuild caches:
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
6. Bring the site back online: `php artisan up`

