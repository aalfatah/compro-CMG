<?php

use App\Features\Auth\Controllers\AuthController;
use App\Features\CompanyProfile\Controllers\CompanyProfileAdminController;
use App\Features\Contact\Controllers\ContactInquiryAdminController;
use App\Features\Hero\Controllers\HeroAdminController;
use App\Features\Home\Controllers\DashboardController;
use App\Features\Home\Controllers\SectionConfigAdminController;
use App\Features\Legality\Controllers\LegalityAdminController;
use App\Features\Navigation\Controllers\NavigationAdminController;
use App\Features\Partners\Controllers\PartnerAdminController;
use App\Features\Projects\Controllers\ProjectAdminController;
use App\Features\Settings\Controllers\SiteSettingAdminController;
use App\Features\Solutions\Controllers\SolutionAdminController;
use Illuminate\Support\Facades\Route;

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/password', [AuthController::class, 'editPassword'])->name('password.edit');
Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');

Route::get('/', fn () => redirect()->route('admin.dashboard'));
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// General & SEO Settings
Route::get('/settings', [SiteSettingAdminController::class, 'edit'])->name('settings.edit');
Route::put('/settings', [SiteSettingAdminController::class, 'update'])->name('settings.update');

// Homepage Section Ordering & Visibility
Route::put('/sections/{section}', [SectionConfigAdminController::class, 'update'])->name('sections.update');
Route::patch('/sections/{section}/toggle', [SectionConfigAdminController::class, 'toggle'])->name('sections.toggle');

// Navigation Menus
Route::get('/navigation', [NavigationAdminController::class, 'index'])->name('navigation.index');
Route::post('/navigation', [NavigationAdminController::class, 'store'])->name('navigation.store');
Route::put('/navigation/{menu}', [NavigationAdminController::class, 'update'])->name('navigation.update');
Route::patch('/navigation/{menu}/toggle', [NavigationAdminController::class, 'toggle'])->name('navigation.toggle');
Route::delete('/navigation/{menu}', [NavigationAdminController::class, 'destroy'])->name('navigation.destroy');

// Hero Slides
Route::resource('hero', HeroAdminController::class)->except(['show']);
Route::patch('/hero/{hero}/toggle', [HeroAdminController::class, 'toggle'])->name('hero.toggle');

// Company Profile, Vision/Mission & Core Values
Route::get('/about', [CompanyProfileAdminController::class, 'edit'])->name('about.edit');
Route::put('/about', [CompanyProfileAdminController::class, 'update'])->name('about.update');
Route::post('/about/values', [CompanyProfileAdminController::class, 'storeValue'])->name('about.values.store');
Route::put('/about/values/{value}', [CompanyProfileAdminController::class, 'updateValue'])->name('about.values.update');
Route::patch('/about/values/{value}/toggle', [CompanyProfileAdminController::class, 'toggleValue'])->name('about.values.toggle');
Route::delete('/about/values/{value}', [CompanyProfileAdminController::class, 'destroyValue'])->name('about.values.destroy');

// Company Legality & KBLI
Route::resource('legality', LegalityAdminController::class)->except(['show']);
Route::patch('/legality/{legality}/toggle', [LegalityAdminController::class, 'toggle'])->name('legality.toggle');

// Solutions, Categories & Feature Items
Route::get('/solutions', [SolutionAdminController::class, 'index'])->name('solutions.index');
Route::post('/solutions/categories', [SolutionAdminController::class, 'storeCategory'])->name('solutions.categories.store');
Route::put('/solutions/categories/{category}', [SolutionAdminController::class, 'updateCategory'])->name('solutions.categories.update');
Route::patch('/solutions/categories/{category}/toggle', [SolutionAdminController::class, 'toggleCategory'])->name('solutions.categories.toggle');
Route::delete('/solutions/categories/{category}', [SolutionAdminController::class, 'destroyCategory'])->name('solutions.categories.destroy');
Route::get('/solutions/create', [SolutionAdminController::class, 'create'])->name('solutions.create');
Route::post('/solutions', [SolutionAdminController::class, 'store'])->name('solutions.store');
Route::get('/solutions/{solution}/edit', [SolutionAdminController::class, 'edit'])->name('solutions.edit');
Route::put('/solutions/{solution}', [SolutionAdminController::class, 'update'])->name('solutions.update');
Route::patch('/solutions/{solution}/toggle', [SolutionAdminController::class, 'toggle'])->name('solutions.toggle');
Route::delete('/solutions/{solution}', [SolutionAdminController::class, 'destroy'])->name('solutions.destroy');
Route::post('/solutions/{solution}/items', [SolutionAdminController::class, 'storeItem'])->name('solutions.items.store');
Route::put('/solutions/{solution}/items/{item}', [SolutionAdminController::class, 'updateItem'])->name('solutions.items.update');
Route::delete('/solutions/{solution}/items/{item}', [SolutionAdminController::class, 'destroyItem'])->name('solutions.items.destroy');

// Projects / Portfolio
Route::resource('projects', ProjectAdminController::class)->except(['show']);
Route::patch('/projects/{project}/toggle', [ProjectAdminController::class, 'toggle'])->name('projects.toggle');

// Partners & Customers
Route::resource('partners', PartnerAdminController::class)->except(['show']);
Route::patch('/partners/{partner}/toggle', [PartnerAdminController::class, 'toggle'])->name('partners.toggle');

// Contact Inquiries Inbox
Route::get('/inquiries', [ContactInquiryAdminController::class, 'index'])->name('inquiries.index');
Route::get('/inquiries/{inquiry}', [ContactInquiryAdminController::class, 'show'])->name('inquiries.show');
Route::patch('/inquiries/{inquiry}/status', [ContactInquiryAdminController::class, 'updateStatus'])->name('inquiries.status');
Route::delete('/inquiries/{inquiry}', [ContactInquiryAdminController::class, 'destroy'])->name('inquiries.destroy');
