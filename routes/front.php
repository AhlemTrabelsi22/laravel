<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\Front\NewsletterController;
use App\Http\Controllers\Front\QuestionController;
use App\Http\Controllers\Front\AnswerController;
use App\Http\Controllers\Front\ListingController;
use App\Http\Controllers\Front\CommentController;
use App\Http\Controllers\Front\ReactionController;
use App\Http\Controllers\Front\AIController;

/*
|--------------------------------------------------------------------------
| Front Office Routes (Client Application)
|--------------------------------------------------------------------------
|
| These are the public-facing routes for the front office application.
| Users (non-admin) will interact with the application through these routes.
|
| These routes will be accessible via:
| - localhost:8000/* (root domain)
|
*/

use App\Http\Controllers\Front\RepairRequestController;



use App\Http\Controllers\Front\RepairTicketController;



Route::post('/listings/{listing}/finish-repair', [RepairRequestController::class, 'finishRepair'])
    ->name('repair.finish');


// Liste des tickets terminés (finished)
Route::get('/repair-tickets/history', [RepairTicketController::class, 'history'])
    ->name('repair.tickets.history');


    Route::post('/listings/{listing}/finish-repair', [RepairRequestController::class, 'finishRepair'])
    ->name('repair.finish');




Route::prefix('repair-requests')->name('repair.requests.')->group(function () {
    Route::get('/', [RepairRequestController::class, 'index'])->name('index'); // liste toutes
    Route::get('/pending', [RepairRequestController::class, 'pending'])->name('pending'); // pending
    Route::get('/accepted', [RepairRequestController::class, 'accepted'])->name('accepted'); // accepted

    Route::get('/{repairRequest}', [RepairRequestController::class, 'show'])->name('show'); // détails
    Route::get('/{repairRequest}/edit', [RepairRequestController::class, 'edit'])->name('edit'); // modifier
    Route::put('/{repairRequest}', [RepairRequestController::class, 'update'])->name('update'); // update

    Route::put('/{repairRequest}/accept', [RepairRequestController::class, 'accept'])->name('accept');
    Route::put('/{repairRequest}/reject', [RepairRequestController::class, 'reject'])->name('reject');
    Route::delete('/{repairRequest}/delete', [RepairRequestController::class, 'deleteRequest'])->name('deleteRequest');

    Route::put('/{listing}/start-repair', [RepairRequestController::class, 'startRepair'])->name('startRepair');
    Route::put('/{listing}/finish-repair', [RepairRequestController::class, 'finishRepair'])->name('finishRepair');
});
















// Edit form pour les demandes en cours
Route::get('/repair-requests/{id}/edit', [RepairRequestController::class, 'edit'])
    ->name('repair.requests.edit');

    Route::prefix('repair-requests')->name('repair.requests.')->group(function () {
    Route::get('/', [RepairRequestController::class, 'index'])->name('index');
    Route::get('/{repairRequest}/edit', [RepairRequestController::class, 'edit'])->name('edit');
    Route::put('/{repairRequest}', [RepairRequestController::class, 'update'])->name('update');
});

// Update la demande
Route::put('/repair-requests/{id}', [RepairRequestController::class, 'update'])
    ->name('repair.requests.update');



// Supprimer une demande de réparation
Route::delete('/repair-requests/{repairRequest}', [RepairRequestController::class, 'destroy'])
    ->name('repair.requests.destroy');


// Route pour éditer une demande de réparation
Route::get('/repair-requests/{repairRequest}/edit', [RepairRequestController::class, 'edit'])
    ->name('repair.requests.edit');

// Route pour mettre à jour après édition
Route::put('/repair-requests/{repairRequest}', [RepairRequestController::class, 'update'])
    ->name('repair.requests.update');




Route::get('/repair-requests/pending', [RepairRequestController::class, 'pending'])
    ->name('repair.requests.pending');

Route::patch('/repair-requests/{repairRequest}/update-status', [RepairRequestController::class, 'updateStatus'])
    ->name('repair.requests.updateStatus');

Route::get('/repair-requests/accepted', [RepairRequestController::class, 'accepted'])
    ->name('repair.requests.accepted');

// ✅ Routes Repair Requests (centralisées)
Route::prefix('repair-requests')->name('repair.requests.')->group(function () {
    Route::get('/', [RepairRequestController::class, 'index'])->name('index'); // toutes
    Route::get('/pending', [RepairRequestController::class, 'pending'])->name('pending'); // en attente
    Route::get('/{repairRequest}', [RepairRequestController::class, 'show'])->name('show'); // détail
    Route::put('/{id}/accept', [RepairRequestController::class, 'accept'])->name('accept');
    Route::put('/{id}/reject', [RepairRequestController::class, 'reject'])->name('reject');
});

// Repair Requests Pending
//Route::get('/repair-requests/pending', [RepairRequestController::class, 'pending'])
    //->name('repair.requests.pending');

// Page liste avec actions
Route::get('/repair-requests-action', [RepairRequestController::class, 'actionList'])->name('repair.requests.actionList');

// Accepter / Refuser
Route::patch('/repair-requests/{repairRequest}/update-status', [RepairRequestController::class, 'updateStatus'])->name('repair.requests.updateStatus');


// Repair Requests LISTE et DETAILS
Route::get('/repair-requests', [RepairRequestController::class, 'index'])->name('repair.requests.index');
Route::get('/repair-requests/{repairRequest}', [RepairRequestController::class, 'show'])->name('repair.requests.show');

// Repair Requests botton de repair
Route::middleware('auth')->group(function () {
    Route::post('/listings/{listing}/repair-requests', [RepairRequestController::class, 'store'])
        ->name('repair.requests.store');
});

// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');

// Blog
Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Forum / Questions (Public - Browse and View)
Route::get('/questions', [QuestionController::class, 'index'])->name('front.questions.index');
Route::get('/questions/{question}', [QuestionController::class, 'show'])->name('front.questions.show');
Route::get('/questions/{question}/summarize', [AIController::class, 'summarize'])->name('front.questions.summarize');

// Listings (Public - Browse, View & Create)
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
// IMPORTANT: Specific routes (like 'create') MUST come BEFORE wildcard routes (like {listing})
Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create')->middleware('auth', 'not.admin');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

// Front Office Authentication (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.attempt');
    
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.attempt');
});

// Front Office Authenticated Routes
Route::middleware(['auth', 'not.admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    
    // Dashboard
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    
    // Profile
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Listings (Store, Edit, Delete) - Create route is above to avoid route conflict
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::post('/listings/{listing}/toggle-hide', [ListingController::class, 'toggleHide'])->name('listings.toggle-hide');
    
    // Comments (Rate limited to prevent spam)
    Route::post('/listings/{listing}/comments', [CommentController::class, 'store'])
        ->name('listings.comments.store')
        ->middleware('throttle:10,1'); // 10 comments per minute
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])
        ->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
    
    // Reactions (Rate limited)
    Route::post('/listings/{listing}/reactions/toggle', [ReactionController::class, 'toggle'])
        ->name('listings.reactions.toggle')
        ->middleware('throttle:30,1'); // 30 reactions per minute
    
    // Forum / Questions (Authenticated - Create, Edit, Delete)
    Route::post('/questions', [QuestionController::class, 'store'])->name('front.questions.store');
    Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('front.questions.edit');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('front.questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('front.questions.destroy');
    Route::post('/questions/{question}/resolve/{answer}', [QuestionController::class, 'resolve'])->name('front.questions.resolve');
    
    // Answers (Rate limited to prevent spam)
    Route::post('/questions/{question}/answers', [AnswerController::class, 'store'])
        ->name('front.answers.store')
        ->middleware('throttle:10,1'); // 10 answers per minute
    Route::put('/answers/{answer}', [AnswerController::class, 'update'])->name('front.answers.update');
    Route::delete('/answers/{answer}', [AnswerController::class, 'destroy'])->name('front.answers.destroy');
    
    // Like answer (Rate limited)
    Route::post('/answers/{answer}/like', [AnswerController::class, 'like'])
        ->name('front.answers.like')
        ->middleware('throttle:60,1'); // 60 likes per minute
    Route::post('/questions/{question}/increment-view', [QuestionController::class, 'incrementView'])
    ->name('front.questions.increment-view');

    // AI Features (Authenticated for auto-answer)
    Route::post('/questions/{question}/auto-answer', [AIController::class, 'autoAnswer'])->name('front.questions.auto-answer');
});