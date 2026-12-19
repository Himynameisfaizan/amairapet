<?php

use App\Http\Controllers\Admin\CustomPageController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/* =========================================================
   FRONTEND ROUTES — AMAIRA PET SHOP
========================================================= */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::post('/inquiry', [PageController::class, 'storeInquiry'])->name('inquiry.store');

// About Us + Dropdown Pages
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/health-vaccination-promise', [PageController::class, 'healthPromise'])->name('health.promise');
Route::get('/happy-pet-parents', [PageController::class, 'happyParents'])->name('happy.parents');

// Meaningful SEO Custom / Location Pages (Hub + Single Page + 301 legacy redirect)
Route::get('/locations', [PageController::class, 'locations'])->name('locations.index');
Route::get('/locations/{slug}', [PageController::class, 'customPage'])->name('locations.show');
Route::get('/page/{slug}', fn (string $slug) => redirect()->route('locations.show', $slug, 301))->name('custom.page');

// Breeds, Category & Breed Details
Route::get('/breeds', [PageController::class, 'breeds'])->name('breeds.index');
Route::get('/breed/{slug}', [PageController::class, 'breedDetail'])->name('breeds.show');
Route::post('/breed/{slug}/review', [PageController::class, 'storeBreedReview'])->name('breeds.review');
Route::get('/category/{slug}', [PageController::class, 'category'])->name('categories.show');

// Gallery, Blog & Contact
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogDetail'])->name('blog.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Debug-only DB Check (auto 404 when APP_DEBUG=false)
Route::get('/db-check', [PageController::class, 'dbCheck'])->name('db.check');

/* =========================================================
   ADMIN PANEL ROUTES — CUSTOM / LOCATION PAGES CRUD
   (In routes ko apne existing `/amaira-portal` auth:admin group ke andar paste karo)
========================================================= */
Route::prefix('amaira-portal')
    ->middleware(['web', 'auth:admin'])
    ->name('admin.')
    ->group(function () {
        Route::resource('custom-pages', CustomPageController::class)->except(['show']);
        Route::patch('custom-pages/{custom_page}/toggle', [CustomPageController::class, 'toggleStatus'])
            ->name('custom-pages.toggle');
    });
