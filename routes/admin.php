<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;

$adminPrefix = trim((string) config('cms.admin_prefix', 'amaira-portal'), '/');

Route::prefix($adminPrefix)
    ->name('admin.')
    ->middleware(['web', 'security.headers'])
    ->group(function () {

        // Guest-only Admin Authentication Routes
        Route::middleware('admin.guest')->group(function () {
            Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
            Route::post('/login', [AuthController::class, 'login'])
                ->middleware('throttle:10,1')
                ->name('login.submit');
        });

        // Protected Admin Panel Routes (Auth + Active Account Check)
        Route::middleware(['admin.auth', 'admin.active'])->group(function () {
            Route::get('/', fn () => redirect()->route('admin.dashboard'));
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Profile, Password & System Cache
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
            Route::post('/system/clear-cache', [ProfileController::class, 'clearCache'])->name('system.clear-cache');

            // Logout
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

            /*
            |------------------------------------------------------------------
            | Phase 2 - Phase 5 CMS Module Routes will be mounted right here:
            | - Logos & Site Settings
            | - Hero / Banners
            | - About Us (CKEditor 5)
            | - Gallery Manager
            | - Blogs
            | - Categories & Products/Breeds
            | - Testimonials & FAQs
            | - Inquiries, SEO & Audit Logs
            |------------------------------------------------------------------
            */
        });
    });
