# Waste2Product - Laravel Application

A Laravel 12 application with **complete separation** between Admin Panel and Front Office (Client App).

## � NEW: Spark Template Integration

The frontend has been fully integrated with the **Spark - Free App Landing Page Template**!

✅ **What's New:**

-   Professional, modern landing page design
-   Fully responsive (mobile, tablet, desktop)
-   Bootstrap 5 framework
-   Smooth animations (WOW.js)
-   Icon fonts (LineIcons)
-   Contact form with validation
-   Newsletter subscription
-   Blog layout ready
-   Pricing plans page

📚 **Quick Links:**

-   [Integration Summary](INTEGRATION_SUMMARY.md) - Overview of what was done
-   [Detailed Integration Guide](TEMPLATE_INTEGRATION.md) - Full documentation
-   [Customization Checklist](CHECKLIST.md) - Track your progress

## �🏗️ Architecture Overview

This application uses a **dual-zone architecture** with strict separation:

### 🔐 Admin Panel

-   **URL**: `http://localhost:8000/admin/*`
-   **Login**: `http://localhost:8000/admin/login`
-   **Controllers**: `app/Http/Controllers/Admin/`
-   **Views**: `resources/views/admin/`
-   **Routes**: `routes/admin.php` (namespace: `admin.*`)
-   **Layout**: TailAdmin template with Alpine.js

### 👥 Front Office (Client App) - ✨ NEW DESIGN!

-   **URL**: `http://localhost:8000/`
-   **Login**: `http://localhost:8000/login`
-   **Controllers**: `app/Http/Controllers/Front/`
-   **Views**: `resources/views/front/`
-   **Routes**: `routes/front.php` (namespace: `front.*`)
-   **Layout**: Spark HTML Template (Integrated)
-   **Template**: Bootstrap 5 + Animations

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              # Admin controllers only
│   │   │   ├── AdminAuthController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── ListingController.php
│   │   │   └── DashboardController.php
│   │   └── Front/              # Front office controllers only
│   │       ├── AuthController.php
│   │       └── HomeController.php
│   └── Middleware/
│       ├── IsAdmin.php         # Protects admin routes (403 for non-admins)
│       ├── RedirectIfAdmin.php # Redirects admins away from front office
│       └── Authenticate.php    # Handles auth redirects
├── Models/
│   ├── User.php               # role: 'user' | 'admin'
│   ├── Category.php
│   └── Listing.php

resources/views/
├── admin/                     # All admin views
│   ├── layouts/
│   │   └── app.blade.php     # Admin layout with TailAdmin
│   ├── partials/
│   │   ├── sidebar.blade.php
│   │   └── header.blade.php
│   ├── auth/
│   │   └── login.blade.php
│   ├── dashboard.blade.php
│   └── [other admin views]
└── front/                     # All front office views
    ├── layouts/
    │   └── app.blade.php     # Front office layout
    ├── auth/
    │   └── login.blade.php
    └── home.blade.php

routes/
├── web.php       # Main entry point (includes admin.php & front.php)
├── admin.php     # All admin routes (prefix: /admin, namespace: admin.*)
├── front.php     # All front office routes (namespace: front.*)
└── auth.php      # ⚠️ DEPRECATED - Do not use
```

---

## 🚀 Quick Start

### Installation

```bash
# Clone and install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
#or
php artisan migrate:refresh --seed

# Build assets
npm run build  # or npm run dev for development

# Start server
php artisan serve
```

### Default Admin Account

After seeding:

**Admin User:**

-   **Email**: `admin@waste2product.com`
-   **Password**: `password`
-   **Role**: `admin`

**Regular Test User:**

-   **Email**: `user@example.com`
-   **Password**: `password`
-   **Role**: `user`

> ⚠️ **Security Note**: Change these passwords after first login!

---

## 🎯 Adding New Features

### ➕ Adding a New Admin Feature

1. **Create Controller** in `app/Http/Controllers/Admin/`

    ```php
    namespace App\Http\Controllers\Admin;

    class ProductController extends Controller {
        // Your methods here
    }
    ```

2. **Add Routes** in `routes/admin.php`

    ```php
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::resource('products', ProductController::class)
            ->names([
                'index' => 'admin.products.index',
                'create' => 'admin.products.create',
                // ... always prefix with 'admin.'
            ]);
    });
    ```

3. **Create Views** in `resources/views/admin/products/`

    ```blade
    @extends('admin.layouts.app')

    @section('content')
        {{-- Your admin content --}}
    @endsection
    ```

4. **Update Sidebar** in `resources/views/admin/partials/sidebar.blade.php`
    ```blade
    <a href="{{ route('admin.products.index') }}">Products</a>
    ```

### ➕ Adding a New Front Office Feature

1. **Create Controller** in `app/Http/Controllers/Front/`

    ```php
    namespace App\Http\Controllers\Front;

    class ProductController extends Controller {
        // Your methods here
    }
    ```

2. **Add Routes** in `routes/front.php`

    ```php
    Route::get('/products', [ProductController::class, 'index'])
        ->name('front.products.index');
    ```

3. **Create Views** in `resources/views/front/products/`

    ```blade
    @extends('front.layouts.app')

    @section('content')
        {{-- Your front office content --}}
    @endsection
    ```

---

## 🔒 Authentication & Authorization

### Middleware Usage

-   **`auth`**: Requires user to be logged in
-   **`admin`**: Requires user to have `role = 'admin'` (returns 403 if not admin)
-   **`not.admin`**: Redirects admins to admin dashboard (for front office routes)

### Examples

```php
// Admin route (only admins can access)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
});

// Front office route (regular users only, no admins)
Route::middleware(['auth', 'not.admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('front.profile.show');
});
```

### Authentication Redirects

Configured in `bootstrap/app.php`:

-   Unauthenticated admin routes → `/admin/login`
-   Unauthenticated front routes → `/login`

---

## 🎨 Styling

-   **Admin Panel**: TailAdmin template + Tailwind CSS (compiled via `admin.css`)
-   **Front Office**: Custom Tailwind CSS (compiled via `app.css`)

Build assets:

```bash
npm run dev   # Development with HMR
npm run build # Production build
```

---

## ⚠️ Important Notes

### Route Naming Convention

**Always** use the namespace prefix in route names:

-   Admin routes: `admin.*` (e.g., `admin.dashboard`, `admin.products.index`)
-   Front routes: `front.*` (e.g., `front.home`, `front.login`)

### Do NOT Use

-   ❌ `route('login')` - Route doesn't exist
-   ❌ `route('logout')` - Route doesn't exist
-   ❌ `routes/auth.php` - Deprecated file

### Always Use

-   ✅ `route('admin.login')` or `route('front.login')`
-   ✅ `route('admin.logout')` or `route('front.logout')`

---

## 📝 Database

### User Model

The `users` table has a `role` column:

-   `'user'`: Regular user (front office access)
-   `'admin'`: Administrator (admin panel access)

Create admin user:

```php
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin User',
    'email' => 'admin@waste2product.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

---

## 🤝 Contributing

1. **Branch Naming**: `name/your-feature` like `wassim/listings`
2. **Follow the architecture**: Keep admin and front office separated
3. **Use proper namespacing**: All routes must have `admin.*` or `front.*` prefix
4. **Clear caches**: Always clear caches after modifying routes/config

### TO FIX

-   Redirecting usre to 403 admin page after front office login when redirected to login from auth functionality
