# Le Goût Royal — Restaurant français & marocain (Marrakech)

Premium restaurant website + admin dashboard built with **Laravel 12**, **Blade**, **Tailwind CSS 4**, **Vanilla JS** and **MySQL**.

## Features

- **Public site**: full-screen hero slider, signature dishes, about, chef, gallery (lightbox), testimonials, hours & map, newsletter.
- **Menu**: 6 categories, 36 dishes, instant category filters + accent-insensitive search, dish detail modal.
- **Reservations**: date / time slot / guests / contact / requests, validated server-side (no past dates, max 90 days ahead, slots ≥ 1 h ahead, 1–12 guests), stored in MySQL with a booking reference.
- **Contact**: form stored in MySQL, phone, WhatsApp, e-mail, address, Google Maps, hours, socials.
- **Admin** (`/admin`, session auth + `access-admin` gate): statistics & charts, categories CRUD, dishes CRUD with image upload, reservations (confirm / reject / cancel / note / delete), messages (read / unread / delete), newsletter (CSV export), restaurant settings.

## Requirements

PHP 8.2+ (pdo_mysql, mbstring, gd, fileinfo, zip), Composer 2, Node 20+, MySQL 8.

## Installation

```bash
git clone <repo-url> le-gout-royal && cd le-gout-royal
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Database configuration

```sql
CREATE DATABASE le_gout_royal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'legout'@'localhost' IDENTIFIED BY 'change-me';
GRANT ALL PRIVILEGES ON le_gout_royal.* TO 'legout'@'localhost';
```

`.env`:

```dotenv
APP_URL=http://localhost:8000
APP_LOCALE=fr
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=le_gout_royal
DB_USERNAME=legout
DB_PASSWORD=change-me
FILESYSTEM_DISK=public

# Optional: credentials used by the seeder for the first admin
ADMIN_EMAIL=admin@legoutroyal.ma
ADMIN_PASSWORD=change-me
```

### Migrations & demo data

```bash
php artisan migrate --seed          # first install
php artisan migrate:fresh --seed    # reset everything
```

Seeds categories, 36 dishes, restaurant settings, demo reservations/messages and the admin account from `ADMIN_EMAIL` / `ADMIN_PASSWORD`.

### Storage (uploaded dish images)

```bash
php artisan storage:link
```

Uploaded images go to `storage/app/public/dishes` and are served from `/storage/dishes/...`. Bundled photos live in `public/images`.

### Build & run

```bash
npm run build          # production assets (or `npm run dev` while developing)
php artisan serve      # http://localhost:8000
```

## Admin account

```bash
php artisan admin:create
# or non-interactive
php artisan admin:create --name="Karim Benali" --email=karim@legoutroyal.ma --password="a-strong-password"
```

Running it with an existing e-mail promotes that user to admin and updates the password. Log in at **/admin/login**.

## Tests

```bash
php artisan test
```

Feature tests (SQLite in-memory) cover public pages, reservation rules, contact/newsletter, admin authentication/authorization and all admin CRUD actions.

## Production checklist

- `APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL`
- `php artisan config:cache route:cache view:cache`
- `npm run build`, `php artisan storage:link`
- Configure `MAIL_*` if you add e-mail notifications
