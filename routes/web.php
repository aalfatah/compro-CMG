<?php

use App\Features\Auth\Controllers\AuthController;
use App\Features\CompanyProfile\Controllers\AboutPublicController;
use App\Features\Contact\Controllers\ContactPublicController;
use App\Features\Home\Controllers\HomeController;
use App\Features\Legality\Controllers\LegalityPublicController;
use App\Features\Projects\Controllers\ProjectPublicController;
use App\Features\Solutions\Controllers\SolutionPublicController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lang/{locale}', [HomeController::class, 'switchLocale'])->whereIn('locale', ['en', 'id'])->name('locale.switch');
Route::get('/search', [HomeController::class, 'search'])->name('search');

Route::get('/about', [AboutPublicController::class, 'show'])->name('about');
Route::get('/legality', [LegalityPublicController::class, 'index'])->name('legality');

Route::get('/solutions', [SolutionPublicController::class, 'index'])->name('solutions.index');
Route::get('/solutions/{slug}', [SolutionPublicController::class, 'show'])->name('solutions.show');

Route::get('/projects', [ProjectPublicController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectPublicController::class, 'show'])->name('projects.show');

Route::get('/contact', [ContactPublicController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactPublicController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

// Admin Guest Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
});
