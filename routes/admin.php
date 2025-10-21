<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ListingController as AdminListing;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\AnswerController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| All routes for the admin dashboard area. These routes are protected
| by the 'auth' and 'admin' middleware to ensure only authenticated
| admin users can access them.
|
| These routes will be accessible via:
| - localhost:8000/admin/* (regular)
| - admin.localhost:8000/* (subdomain - requires configuration)
|
*/

// Admin Authentication (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');
    
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.attempt');
});

// Admin Authenticated Routes
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');
    
    // Dashboard Home
    Route::view('/', 'admin.dashboard')->name('dashboard');

    // Categories Management
    Route::prefix('categories')->name('categories.')->controller(AdminCategory::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{category}/edit', 'edit')->name('edit');
        Route::patch('/{category}', 'update')->name('update');
        Route::delete('/{category}', 'destroy')->name('destroy');
        Route::patch('/{category}/toggle', 'toggle')->name('toggle');
    });

    // Listings Management
    Route::prefix('listings')->name('listings.')->controller(AdminListing::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{listing}/edit', 'edit')->name('edit');
        Route::patch('/{listing}', 'update')->name('update');
        Route::delete('/{listing}', 'destroy')->name('destroy');
        Route::patch('/{listing}/toggle', 'toggle')->name('toggle');
    });

    // Listing Comments Management (nested under listings)
    Route::prefix('listings/{listing}/comments')->name('listings.comments.')->controller(\App\Http\Controllers\Admin\ListingCommentController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{comment}/edit', 'edit')->name('edit');
        Route::patch('/{comment}', 'update')->name('update');
        Route::delete('/{comment}', 'destroy')->name('destroy');
    });

    // Questions Management
    Route::prefix('questions')->name('questions.')->controller(QuestionController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{question}/edit', 'edit')->name('edit');
        Route::patch('/{question}', 'update')->name('update');
        Route::delete('/{question}', 'destroy')->name('destroy');
        
        // Custom actions
        Route::post('/{question}/resolve/{answer}', 'resolve')->name('resolve');
        Route::post('/{question}/unresolve', 'unresolve')->name('unresolve');
    });

    // Answers Management (nested under questions)
    Route::prefix('questions/{question}/answers')->name('questions.answers.')->controller(AnswerController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{answer}/edit', 'edit')->name('edit');
        Route::patch('/{answer}', 'update')->name('update');
        Route::delete('/{answer}', 'destroy')->name('destroy');

        // Custom action
        Route::post('/{answer}/mark-as-best', 'markAsBest')->name('mark-as-best');
    });
});
