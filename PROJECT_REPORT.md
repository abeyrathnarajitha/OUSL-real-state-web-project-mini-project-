# Project Report: My Property — Real Estate Listing Management Website

**Course:** EEI3347 — Web Application Development  
**Institution:** The Open University of Sri Lanka (OUSL)  
**Project Title:** My Property — Dynamic Real Estate Listing Management Website  
**Tagline:** *"Find Your Property. Make Your Move."*  
**Student Name:** *[Student to fill in]*  
**Registration Number:** *[Student to fill in]*  
**Date:** *[Student to fill in]*  

---

## 1. Introduction

### 1.1 Purpose of the Project
Finding, advertising, and managing real estate properties in Sri Lanka often relies on scattered social media posts or printed classifieds that quickly become outdated. **My Property** is a dynamic, database-driven web application developed using the Laravel PHP framework to provide a centralized, secure platform where registered users can publish, browse, update, and delete real estate advertisements.

### 1.2 Project Objectives
- To implement secure user registration, login, and logout using Laravel's built-in authentication and password hashing.
- To enable authenticated users to create property listings with validated image uploads.
- To provide a paginated directory (**All Properties**) displaying all community listings newest first.
- To provide a dedicated **My Listings** page where users can view, edit, and delete only their own advertisements.
- To enforce server-side ownership authorization so users cannot modify or delete another user's listings.
- To design a clean, responsive user interface suitable for desktop, tablet, and mobile devices.

---

## 2. System Requirements

### 2.1 Software Requirements
- **Operating System:** Linux / Windows / macOS (GitHub Codespaces Linux container)
- **Web Framework:** Laravel 12 (PHP 8.2+)
- **Database:** SQLite (development), MySQL 8+ (production)
- **Frontend:** Blade Templates, HTML5, CSS3, Bootstrap 5
- **Dependency Manager:** Composer 2.x
- **IDE / Editor:** Visual Studio Code / GitHub Codespaces
- **Web Browser:** Google Chrome, Mozilla Firefox, or Microsoft Edge

### 2.2 Hardware Requirements
- **Processor:** Dual-core 2.0 GHz or higher
- **RAM:** Minimum 4 GB (8 GB recommended)
- **Storage:** Minimum 2 GB free disk space

### 2.3 Development Environment
The project is structured inside the repository directory `real-estate/` and is designed to run in GitHub Codespaces or a local PHP/Composer environment using `php artisan serve` and SQLite.

---

## 3. System Architecture

My Property follows Laravel's **Model-View-Controller (MVC)** architecture:

```text
+-------------------+        HTTP Request        +-----------------------+
|   Web Browser     | -------------------------> |   routes/web.php      |
| (Desktop/Mobile)  | <------------------------- |  (auth / guest MW)    |
+-------------------+        HTML Response       +-----------+-----------+
                                                             |
                                                             v
+-------------------+                            +-----------------------+
|   Blade Views     | <----- View Data --------- |     Controllers       |
| (Bootstrap 5 UI)  |                            | Home / Auth / Property|
+-------------------+                            +-----+-----------+-----+
                                                       |           |
                                        Authorization  |           | Eloquent ORM
                                                       v           v
                                           +---------------+  +---------------+
                                           | PropertyPolicy|  |    Models     |
                                           +---------------+  | User/Property |
                                                              +-------+-------+
                                                                      |
                                                                      v
                                                              +---------------+
                                                              | SQLite/MySQL  |
                                                              | + Public Disk |
                                                              +---------------+
```

---

## 4. Use Case Diagram

```text
                      +-----------------------------------+
                      |            My Property            |
                      +-----------------------------------+
  +-------+           |  ( View Home Page )               |
  | Guest | --------> |  ( Register Account )             |
  +-------+           |  ( Login )                        |
                      +-----------------------------------+
  +--------------+    |  ( View All Properties / Search ) |
  | Registered   | -> |  ( View Property Details )        |
  | User         | -> |  ( Create Property Listing )      |
  +--------------+ -> |  ( View My Listings )             |
                      |  ( Edit Own Property )            |
                      |  ( Delete Own Property )          |
                      |  ( Logout )                       |
                      +-----------------------------------+
```

---

## 5. Database Design

### 5.1 Entity-Relationship (ER) Diagram

```text
+---------------------------+          +-------------------------------+
|          users            |          |          properties           |
+---------------------------+          +-------------------------------+
| PK  id (BIGINT)           | 1      * | PK  id (BIGINT)               |
|     name (VARCHAR)        +----------+ FK  user_id (BIGINT)          |
| UQ  email (VARCHAR)       | publishes|     title (VARCHAR)           |
|     password (VARCHAR)    |          |     property_image (VARCHAR)  |
|     remember_token        |          |     description (TEXT)        |
|     created_at            |          |     location (VARCHAR)        |
|     updated_at            |          |     price (DECIMAL 15,2)      |
+---------------------------+          |     contact_number (VARCHAR)  |
                                       |     created_at                |
                                       |     updated_at                |
                                       +-------------------------------+
```

### 5.2 Database Tables and Relationships

#### `users` Table
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment | Unique user ID |
| `name` | `VARCHAR(255)` | Not Null | Full name of the user |
| `email` | `VARCHAR(255)` | Unique, Not Null | User email address |
| `password` | `VARCHAR(255)` | Not Null | Bcrypt-hashed password |
| `remember_token` | `VARCHAR(100)` | Nullable | Remember-me token |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Record timestamps |

#### `properties` Table
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment | Unique property ID |
| `user_id` | `BIGINT UNSIGNED` | Foreign Key -> `users.id` (`ON DELETE CASCADE`) | Owner of the listing |
| `title` | `VARCHAR(255)` | Not Null | Property title |
| `property_image` | `VARCHAR(255)` | Not Null | Relative path to image |
| `description` | `TEXT` | Not Null | Detailed property description |
| `location` | `VARCHAR(255)` | Not Null | Property address / location |
| `price` | `DECIMAL(15,2)` | Not Null | Price in Sri Lankan Rupees (LKR) |
| `contact_number` | `VARCHAR(20)` | Not Null | Contact phone number |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Listing date and last update |

#### Eloquent Relationships
- `User::properties()` defines `hasMany(Property::class)`.
- `Property::user()` defines `belongsTo(User::class)`.

---

## 6. Implementation

### 6.1 User Registration & Password Hashing
`AuthController::register()` validates `name`, `email` (unique), and `password` (`min:8`, `confirmed`). Passwords are hashed using `Hash::make()` before saving to the database:

```php
$user = User::create([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'password' => Hash::make($validated['password']),
]);
```

### 6.2 Login, Logout & Session Management
- **Login:** `Auth::attempt($credentials)` verifies credentials against the hashed password. On success, `$request->session()->regenerate()` prevents session fixation.
- **Logout:** Handled strictly via `POST /logout`. Calls `Auth::logout()`, `$request->session()->invalidate()`, and `$request->session()->regenerateToken()`.
- **Route Protection:** `routes/web.php` wraps all property routes in `Route::middleware('auth')`.

### 6.3 Property Creation & Image Upload
`PropertyController::store()` validates all inputs including the uploaded image (`image|mimes:jpg,jpeg,png,webp|max:2048`), stores the file on the `public` disk under `properties/`, and creates the record through `$request->user()->properties()->create(...)` so `user_id` is always set from the authenticated session.

### 6.4 Viewing Properties & My Listings
- **All Properties (`index`)**: Uses `Property::with('user')->latest()->paginate(9)` to avoid N+1 queries and show newest listings first.
- **Property Details (`show`)**: Uses Laravel route model binding (`Property $property`), automatically returning `404` for nonexistent IDs.
- **My Listings (`myListings`)**: Queries `$request->user()->properties()->latest()->paginate(9)`.

### 6.5 Property Updating & Deletion
Both `edit`, `update`, and `destroy` invoke `$this->authorize('update', $property)` or `$this->authorize('delete', $property)`, backed by `PropertyPolicy` (`$user->id === $property->user_id`). When replacing an image or deleting a property, the old uploaded file is safely removed from `Storage::disk('public')` if it exists.

### 6.6 Security Implementation Summary
- **Password Hashing:** Bcrypt via `Hash::make()`
- **CSRF Protection:** `@csrf` directive on all POST/PUT/DELETE forms
- **XSS Prevention:** Blade `{{ ... }}` escaped output throughout all views
- **SQL Injection Prevention:** Eloquent ORM and parameterized queries
- **Mass Assignment Protection:** Explicit `$fillable` arrays (excluding `user_id` on `Property`)
- **Server-Side Authorization:** `PropertyPolicy` enforced on edit, update, and delete endpoints

---

## 7. Testing

Automated Feature Tests were written in `real-estate/tests/Feature/`:
- `AuthTest.php`
- `PropertyTest.php`
- `PropertyAuthorizationTest.php`

> **Note for Student:** Run `php artisan test` in your GitHub Codespace / local PHP environment and record the actual execution results in the table below.

| Test ID | Test Case | Input / Action | Expected Result | Actual Result *(Student to verify)* |
|---|---|---|---|---|
| TC-01 | User Registration | Valid name, unique email, matching 8+ char password | Account created, password hashed, redirected to All Properties | *[Run `php artisan test`]* |
| TC-02 | Duplicate Email Registration | Existing email address | Validation error on `email` | *[Run `php artisan test`]* |
| TC-03 | Invalid Login | Wrong password | Error message shown, user stays guest | *[Run `php artisan test`]* |
| TC-04 | Guest Access to Protected Route | `GET /properties` without login | Redirected to `/login` | *[Run `php artisan test`]* |
| TC-05 | Logout | `POST /logout` | Session invalidated, redirected to Home | *[Run `php artisan test`]* |
| TC-06 | Create Property with Valid Image | Valid form + JPG image | Property saved, image stored, redirected to My Listings | *[Run `php artisan test`]* |
| TC-07 | Reject Invalid Image Upload | PDF file uploaded as image | Validation error on `property_image` | *[Run `php artisan test`]* |
| TC-08 | View My Listings | User A opens `/my-listings` | Only User A's properties displayed | *[Run `php artisan test`]* |
| TC-09 | Update Own Property | User A edits own property | Changes saved, existing image preserved if none uploaded | *[Run `php artisan test`]* |
| TC-10 | Delete Own Property | User A deletes own property | Record and uploaded image removed | *[Run `php artisan test`]* |
| TC-11 | Unauthorized Edit/Delete | User A attempts to edit/delete User B's property | HTTP `403 Forbidden` | *[Run `php artisan test`]* |
| TC-12 | Ownership Spoofing | User A submits `user_id` of User B | Ignored; property remains owned by User A | *[Run `php artisan test`]* |

---

## 8. Screenshots

*(Student to capture and insert screenshots from the running application in GitHub Codespaces / local browser)*:
1. Home Page (`/`): `[Insert Screenshot Here]`
2. Register & Login Pages (`/register`, `/login`): `[Insert Screenshot Here]`
3. All Properties Page (`/properties`): `[Insert Screenshot Here]`
4. Property Details Page (`/properties/{id}`): `[Insert Screenshot Here]`
5. Add / Edit Property Form: `[Insert Screenshot Here]`
6. My Listings Page (`/my-listings`): `[Insert Screenshot Here]`
7. Terminal output of `php artisan test`: `[Insert Screenshot Here]`

---

## 9. Challenges and Solutions

*(Student to add personal observations from running and testing the project in their environment. Example areas to reflect on:)*
- **Storage Symbolic Link:** Uploaded images stored in `storage/app/public` are not accessible until `php artisan storage:link` is executed.
- **Ownership Security:** Hiding Edit/Delete buttons in Blade is not sufficient; implementing `PropertyPolicy` ensured direct URL/HTTP requests from other users are blocked with `403 Forbidden`.

---

## 10. Conclusion

My Property fulfills the core objectives of a dynamic, secure real estate listing management system using Laravel. By leveraging Laravel's MVC architecture, Eloquent relationships, authentication, policies, and Blade templating, the application remains clean, maintainable, and easy to extend.

---

## 11. Future Improvements
- Add filtering by price range and property category (House, Apartment, Land, Commercial).
- Support multiple image uploads per property listing.
- Add email verification and password reset flows.
- Integrate interactive location maps (e.g., Leaflet / OpenStreetMap).

---

## 12. References
1. Laravel Official Documentation — https://laravel.com/docs
2. Bootstrap 5 Documentation — https://getbootstrap.com/docs/5.3/
3. PHP Official Manual — https://www.php.net/manual/en/
4. OWASP Web Security Testing Guide — https://owasp.org/www-project-web-security-testing-guide/
