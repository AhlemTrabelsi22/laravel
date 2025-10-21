<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file orchestrates all web routes for the application.
| - Front office routes are loaded from routes/front.php (root domain)
| - Admin routes are loaded from routes/admin.php (prefixed with /admin)
|
| Architecture:
| - Front Office (Client): localhost:8000/
| - Admin Panel: localhost:8000/admin/ or admin.localhost:8000/
|
*/

/*
|--------------------------------------------------------------------------
| Front Office Routes (Root Domain)
|--------------------------------------------------------------------------
*/
require __DIR__.'/front.php';

/*
|--------------------------------------------------------------------------
| Admin Routes (Prefixed or Subdomain)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        require __DIR__.'/admin.php';
    });

// Optionally, you can also set up subdomain routing for admin
// Uncomment the following to enable admin.localhost:8000 access
/*
Route::domain('admin.' . parse_url(config('app.url'), PHP_URL_HOST))
    ->name('admin.')
    ->group(function () {
        require __DIR__.'/admin.php';
    });
*/
