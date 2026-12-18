<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Home & Global Inquiry
Route::get('/', [PageController::class, 'home'])->name('home');
Route::post('/inquiry', [PageController::class, 'storeInquiry'])->name('inquiry.store');

// About Us + Dropdown Pages
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/health-vaccination-promise', [PageController::class, 'healthPromise'])->name('health.promise');
Route::get('/happy-pet-parents', [PageController::class, 'happyParents'])->name('happy.parents');
Route::get('/page/{slug}', [PageController::class, 'customPage'])->name('custom.page');

// Breeds, Category & Breed Details (+ Review Submit)
Route::get('/breeds', [PageController::class, 'breeds'])->name('breeds.index');
Route::get('/breed/{slug}', [PageController::class, 'breedDetail'])->name('breeds.show');
Route::post('/breed/{slug}/review', [PageController::class, 'storeBreedReview'])->name('breeds.review');
Route::get('/category/{slug}', [PageController::class, 'category'])->name('categories.show');

// Gallery & Blog
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogDetail'])->name('blog.show');

// Contact Us
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Debug-only DB & Media Check (returns 404 when APP_DEBUG=false)
Route::get('/db-check', [PageController::class, 'dbCheck'])->name('db.check');