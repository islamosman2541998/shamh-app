<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\Route::middleware(['web', 'admin.locale', 'auth', 'active', 'permission:dashboard.view'])->prefix('dashboard')->name('admin.')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'locale' => \App\Http\Middleware\SetLocale::class,
            'english' => \App\Http\Middleware\EnsureEnglishEnabled::class,
            'active' => \App\Http\Middleware\EnsureUserIsActive::class,
            'admin.locale' => \App\Http\Middleware\SetAdminLocale::class,
            'maintenance' => \App\Http\Middleware\SiteMaintenance::class,
            'page.cache' => \App\Http\Middleware\CachePage::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        // Runs before routing so old links that no longer exist can still be redirected.
        $middleware->prepend(\App\Http\Middleware\HandleRedirects::class);
        $middleware->append(\App\Http\Middleware\ApplyTimezone::class);
        // Public booking form: pages are fully cached, so a per-session CSRF token cannot be embedded.
        // The endpoint is protected by a honeypot, a 5/min rate limit and optional captcha instead.
        $middleware->validateCsrfTokens(except: ['booking']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
