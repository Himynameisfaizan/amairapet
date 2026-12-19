<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

$adminPrefix = trim((string) config('cms.admin_prefix', 'amaira-portal'), '/');

Route::prefix($adminPrefix)
    ->name('admin.')
    ->middleware(['web', 'security.headers'])
    ->group(function () {

        // Guest-only Admin Auth
        Route::middleware('admin.guest')->group(function () {
            Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
            Route::post('/login', [AuthController::class, 'login'])
                ->middleware('throttle:10,1')
                ->name('login.submit');
        });

        // Authenticated + Active Admin Panel Routes
        Route::middleware(['admin.auth', 'admin.active'])->group(function () {
            Route::get('/', fn () => redirect()->route('admin.dashboard'));
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/custom-pages', [CustomPageController::class, 'index'])->name('custom-pages.index');

            // Profile, Password & Cache
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
            Route::post('/system/clear-cache', [ProfileController::class, 'clearCache'])->name('system.clear-cache');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

            // 1. Logos & Branding
            Route::middleware('admin.permission:manage_logos')->group(function () {
                Route::get('/logos', [LogoController::class, 'index'])->name('logos.index');
                Route::put('/logos', [LogoController::class, 'update'])->name('logos.update');
            });

            // 2. Hero Section & Banners
            Route::middleware('admin.permission:manage_banners')->group(function () {
                Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
                Route::put('/banners/hero', [BannerController::class, 'updateHero'])->name('banners.hero.update');
                Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create');
                Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
                Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
                Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
                Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');
            });

            // 3. About Us & Sections (CKEditor 5)
            Route::middleware('admin.permission:manage_about')->group(function () {
                Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
                Route::put('/about', [AboutController::class, 'update'])->name('about.update');
                Route::post('/about/sections', [AboutController::class, 'storeSection'])->name('about.sections.store');
                Route::delete('/about/sections/{section}', [AboutController::class, 'destroySection'])->name('about.sections.destroy');
            });

            // 4. Gallery Manager (Multi-Upload)
            Route::middleware('admin.permission:manage_gallery')->group(function () {
                Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
                Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
                Route::put('/gallery/{id}', [GalleryController::class, 'update'])->name('gallery.update');
                Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
            });

            // 5. Blogs CRUD
            Route::middleware('admin.permission:manage_blogs')->group(function () {
                Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
                Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
                Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
                Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
                Route::put('/blogs/{id}', [BlogController::class, 'update'])->name('blogs.update');
                Route::delete('/blogs/{id}', [BlogController::class, 'destroy'])->name('blogs.destroy');
            });

            // 6. Categories CRUD
            Route::middleware('admin.permission:manage_categories')->group(function () {
                Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
                Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
                Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
                Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
                Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
                Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
            });

            // 7. Products / Breeds CRUD + Multi-Image Gallery
            Route::middleware('admin.permission:manage_products')->group(function () {
                Route::get('/products', [ProductController::class, 'index'])->name('products.index');
                Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
                Route::post('/products', [ProductController::class, 'store'])->name('products.store');
                Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
                Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
                Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
                Route::delete('/products/gallery-image/{image}', [ProductController::class, 'destroyGalleryImage'])->name('products.images.destroy');
            });

            // 8. Testimonials CRUD
            Route::middleware('admin.permission:manage_testimonials')->group(function () {
                Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
                Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
                Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
                Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
                Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
                Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
            });

            // 9. FAQs CRUD
            Route::middleware('admin.permission:manage_faqs')->group(function () {
                Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
                Route::get('/faqs/create', [FaqController::class, 'create'])->name('faqs.create');
                Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
                Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
                Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
                Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');
            });

            // 10. Inquiries / Leads Inbox + CSV Export
            Route::middleware('admin.permission:manage_inquiries')->group(function () {
                Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
                Route::put('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
                Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
                Route::get('/inquiries/export/csv', [InquiryController::class, 'exportCsv'])->name('inquiries.export');
            });

            // 11. Centralized SEO & JSON-LD Schema Manager
            Route::middleware('admin.permission:manage_seo')->group(function () {
                Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
                Route::post('/seo', [SeoController::class, 'store'])->name('seo.store');
                Route::put('/seo/{seo}', [SeoController::class, 'update'])->name('seo.update');
            });

            // 12. Site Settings (Contact, Socials, Scripts)
            Route::middleware('admin.permission:manage_settings')->group(function () {
                Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
                Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
            });
        });
    });
