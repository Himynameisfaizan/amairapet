<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::post('/inquiry', [PageController::class, 'storeInquiry'])->name('inquiry.store');

// Debug-only DB & Image Path Checker (returns 404 automatically when APP_DEBUG=false)
Route::get('/db-check', [PageController::class, 'dbCheck'])->name('db.check');

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/breeds', [PageController::class, 'breeds'])->name('breeds.index');
Route::get('/breed/{slug}', [PageController::class, 'breedDetail'])->name('breeds.show');
Route::get('/category/{slug}', [PageController::class, 'category'])->name('categories.show');
Route::get('/gallery', fn () => view('pages.home'))->name('gallery');
Route::get('/blog', fn () => view('pages.home'))->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogDetail'])->name('blog.show');
Route::get('/contact', fn () => view('pages.home'))->name('contact');
