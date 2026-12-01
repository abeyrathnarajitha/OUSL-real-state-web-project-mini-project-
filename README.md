# My Property — Real Estate Listing Management Website

> **"Find Your Property. Make Your Move."**

An undergraduate Web Application Development mini project for **EEI3347 — The Open University of Sri Lanka (OUSL)** built with the **Laravel PHP Framework**, **Blade Templates**, **Bootstrap 5**, and **SQLite** (with MySQL support for production).

---

## Features

- **User Registration & Login**: Session-based authentication with `Hash::make()` password hashing, validation, and session regeneration.
- **Secure Logout**: POST-only logout that invalidates the session and regenerates the CSRF token.
- **Publish Property Listings**: Authenticated users can post houses, apartments, land, and commercial properties with image uploads (`jpg`, `jpeg`, `png`, `webp`, max 2MB).
- **All Properties**: Paginated, newest-first listing directory with search by title or location.
- **Property Details**: Dedicated page showing full property information, image, contact number, listing date, and publisher name.
- **My Listings**: Separate dashboard showing only the logged-in user's own advertisements with View, Edit, and Delete actions.
- **Edit & Delete with Ownership Protection**: Server-side authorization via `PropertyPolicy` ensures users can only modify or delete their own listings.
- **Sample Sri Lankan Data**: 12 realistic listings across Matara, Akuressa, Galle, Weligama, Colombo, and Kandy with local sample images.

---

## Technologies Used

- **Backend**: PHP 8.2+, Laravel 12
- **Frontend**: Blade Templates, HTML5, CSS3, Bootstrap 5
- **Database**: SQLite (development), MySQL (production-ready)
- **Testing**: PHPUnit / Laravel Feature Tests

---

## Installation Instructions

1. **Clone the repository and enter the Laravel project directory:**
   ```bash
   cd real-estate
   ```

2. **Install Composer dependencies:**
   ```bash
   composer install
   ```

3. **Create the `.env` file and generate the application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Create the SQLite database file:**
   ```bash
   touch database/database.sqlite
   ```

5. **Run database migrations:**
   ```bash
   php artisan migrate
   ```

6. **Create the public storage symbolic link (for uploaded property images):**
   ```bash
   php artisan storage:link
   ```

7. **Start the local development server:**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Sample Data Instructions (Development Only)

To populate the local database with 3 demonstration user accounts and 12 Sri Lankan property listings:

```bash
php artisan db:seed
```

Or run migrations and seeding together on a fresh database:

```bash
php artisan migrate:fresh --seed
```

### Local Development Demo Accounts
> **Note:** These accounts are only seeded when `APP_ENV=local` or `APP_ENV=testing`. Never use them in production.

| Name | Email | Password |
|---|---|---|
| Nimal Perera | `nimal@demo.myproperty.lk` | `DemoPass@2026` |
| Sanduni Silva | `sanduni@demo.myproperty.lk` | `DemoPass@2026` |
| Kasun Jayawardena | `kasun@demo.myproperty.lk` | `DemoPass@2026` |

---

## Running Automated Tests

Run the full Laravel PHPUnit test suite inside `real-estate/`:

```bash
php artisan test
```

Test files included:
- `tests/Feature/AuthTest.php` — Registration, login, logout, password hashing, and guest route protection
- `tests/Feature/PropertyTest.php` — Create, read, update, delete, My Listings, and image upload validation
- `tests/Feature/PropertyAuthorizationTest.php` — Ownership checks (403 Forbidden) and `user_id` spoofing prevention

---

## Project Structure Overview

```text
OUSL-real-state-web-project-mini-project-/
├── README.md
├── DEPLOYMENT.md
├── PROJECT_REPORT.md
└── real-estate/
    ├── app/
    │   ├── Http/Controllers/
    │   │   ├── AuthController.php
    │   │   ├── HomeController.php
    │   │   └── PropertyController.php
    │   ├── Models/
    │   │   ├── Property.php
    │   │   └── User.php
    │   ├── Policies/
    │   │   └── PropertyPolicy.php
    │   └── Providers/
    │       └── AppServiceProvider.php
    ├── database/
    │   ├── factories/
    │   ├── migrations/
    │   └── seeders/
    ├── public/
    │   ├── css/style.css
    │   └── images/samples/
    ├── resources/views/
    │   ├── auth/
    │   ├── errors/
    │   ├── layouts/app.blade.php
    │   ├── properties/
    │   └── home.blade.php
    ├── routes/web.php
    └── tests/Feature/
```
