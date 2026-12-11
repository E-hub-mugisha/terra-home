<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

// Terra Home is the landing page. Marketplace, Rent and Brokerage live on
// their own subdomains (see config/terra.php).
Route::get('/', HomeController::class)->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/credits', 'pages.credits')->name('credits');
Route::get('/faq', FaqController::class)->name('faq');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/videos', VideoController::class)->name('videos');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin dashboard: content management for the public site.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('users', Admin\UserController::class)->except('show');
    Route::resource('videos', Admin\VideoController::class)->except('show');
    Route::resource('partners', Admin\PartnerController::class)->except('show');
    Route::resource('posts', Admin\PostController::class)->except('show');
    Route::resource('faqs', Admin\FaqController::class)->except('show');
    Route::resource('messages', Admin\MessageController::class)->only(['index', 'show', 'destroy']);
    Route::patch('messages/{message}/read', [Admin\MessageController::class, 'toggleRead'])->name('messages.toggle-read');
});

require __DIR__.'/auth.php';
