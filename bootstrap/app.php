<?php
/**
 * Laravel 11 / 12 `bootstrap/app.php` configuration
 * Registers `routes/admin.php` + Security & Admin Guard Middleware Aliases
 */

use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\EnsureAdminIsActive;
use App\Http\Middleware\RedirectIfAdminAuthenticated;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Apply security headers across the entire app
        $middleware->append(SecurityHeaders::class);

        // Register Admin Guard & Spatie RBAC aliases
        $middleware->alias([
            'security.headers' => SecurityHeaders::class,
            'admin.auth' => AdminAuthenticate::class,
            'admin.guest' => RedirectIfAdminAuthenticated::class,
            'admin.active' => EnsureAdminIsActive::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
