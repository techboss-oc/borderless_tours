# Borderless Priority Tours — Development Test Accounts

> **CRITICAL PRODUCTION SECURITY WARNING**
>
> The credentials below are **strictly for local development and QA testing**.
> - `TestUserSeeder` is programmatically restricted to `APP_ENV=local` and `APP_ENV=testing` and **will never seed these accounts when `APP_ENV=production`**.
> - If you migrate or import a local database dump to a staging or production server, **immediately change these passwords or delete the `@borderlessptours.test` accounts** in `/admin` (`Admin Users`) before making the website public.
> - All passwords are stored hashed with Bcrypt (`Hash::make` / Eloquent `hashed` cast) and are never exposed anywhere on the public website.

---

## Admin Panel Sign-In URL

- **Local Development URL:** `http://borderlessptours.test/admin` (redirects guests to `/admin/login`)

---

## Seeded Development Accounts

### 1. Super Administrator (`super_admin`)

Full unrestricted access to every module, including Tour Packages, Destinations, Visa Services, UAE Visa Deals, Private Transfers, all 5 Customer Enquiry pipelines & CSV exports, Blog & Travel Guides, Homepage Content, Company Information, Website Settings, SEO Settings, Legal Pages, Activity Logs, and **Admin Users & Roles**.

- **Email:** `superadmin@borderlessptours.test`
- **Password:** `Borderless@Admin2026`

### 2. Content Administrator (`content_manager`)

Scoped editorial access to **Tour Packages, Tour Categories, Destinations & Regions, Visa Services, UAE Visa Deals, Private Transfers, Testimonials, Gallery, Blog & Travel Guides, Legal Pages, and Homepage Content**.
Restricted (`403 Forbidden`) from Customer Enquiries, Company/Website/SEO Settings, and Admin User Management.

- **Email:** `content@borderlessptours.test`
- **Password:** `Borderless@Content2026`

---

## Seeding Development Accounts Locally

```bash
php artisan db:seed --class=RolePermissionSeeder
php artisan db:seed --class=TestUserSeeder
```

*(Running `php artisan db:seed` in `APP_ENV=local` runs both automatically.)*

## Creating a Production Administrator Account

In production (`APP_ENV=production`), create your real administrator account from the command line:

```bash
php artisan borderless:create-admin --name="Operations Director" --email="Ops@borderlessptours.com" --role=super_admin
```

