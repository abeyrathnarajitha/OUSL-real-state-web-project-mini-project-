# Deployment Guide — My Property (Laravel)

This guide explains how to deploy **My Property** to a Laravel-compatible hosting platform (such as a Linux VPS with Nginx/Apache, Laravel Cloud, Railway, Render, or shared cPanel hosting with PHP 8.2+ support).

> **Note:** GitHub Pages only hosts static HTML/CSS/JS websites and **cannot** host a PHP/Laravel application.

---

## 1. Hosting & Server Requirements

- **PHP**: 8.2, 8.3, or 8.4
- **Required PHP Extensions**:
  - `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql` (or `pdo_sqlite`), `tokenizer`, `xml`
- **Composer**: 2.x
- **Web Server**: Nginx or Apache (`mod_rewrite` enabled) with document root pointed to `real-estate/public`
- **Database**: MySQL 8.0+ / MariaDB 10.6+ (recommended for production) or SQLite

---

## 2. Database Setup (Production MySQL Example)

Create a dedicated database and user on your hosting server:

```sql
CREATE DATABASE my_property CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'my_property_user'@'localhost' IDENTIFIED BY 'STRONG_RANDOM_PASSWORD';
GRANT ALL PRIVILEGES ON my_property.* TO 'my_property_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 3. Environment Configuration (`.env`)

Never commit `.env` to Git. On the production server, copy `.env.example` to `.env` inside `real-estate/` and configure:

```env
APP_NAME="My Property"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.example

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_property
DB_USERNAME=my_property_user
DB_PASSWORD=STRONG_RANDOM_PASSWORD

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
FILESYSTEM_DISK=public
CACHE_STORE=database
```

Generate a unique production `APP_KEY`:

```bash
php artisan key:generate --force
```

---

## 4. Install Dependencies

Install only production Composer dependencies (no dev/debug packages):

```bash
cd real-estate
composer install --no-dev --optimize-autoloader
```

*(Bootstrap 5 is loaded via CDN and custom styles are in `public/css/style.css`, so no Node/Vite build step is required.)*

---

## 5. Run Database Migrations

```bash
php artisan migrate --force
```

> **Important:** Do **not** run `SamplePropertySeeder` in production. `DatabaseSeeder` automatically skips demo accounts when `APP_ENV=production`.

---

## 6. Create the Public Storage Link

Uploaded property images are stored in `storage/app/public/properties` and served via `public/storage`:

```bash
php artisan storage:link
```

---

## 7. Set Secure File Permissions

Ensure the web server user (commonly `www-data`) can write to `storage/` and `bootstrap/cache/`, while keeping other files read-only:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## 8. Optimize Laravel Caches for Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 9. Configure Domain & Enable HTTPS

1. Point your domain's DNS `A` record to your server's IP address.
2. Point the web server virtual host root to `/path/to/real-estate/public`.
3. Enable HTTPS using Let's Encrypt (`certbot --nginx` or `certbot --apache`) or your hosting provider's SSL panel.
4. Confirm `APP_URL=https://yourdomain.example` and `SESSION_SECURE_COOKIE=true` in `.env`.

---

## 10. Final Production Verification Checklist

- [ ] `APP_ENV=production` and `APP_DEBUG=false`
- [ ] No `.env` file or credentials committed to Git
- [ ] Homepage loads over HTTPS without mixed-content warnings
- [ ] User registration, login, and logout work
- [ ] Creating a property with an image upload stores and displays the image via `/storage/properties/...`
- [ ] Editing and deleting another user's property returns `403 Access Denied`
- [ ] Nonexistent URLs return the custom `404` page without stack traces
