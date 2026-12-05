<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Site\BookingController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\RobotsController;
use App\Http\Controllers\Site\SitemapController;
use Illuminate\Support\Facades\Route;

/*
| Public site. Registered twice: Arabic (no prefix, default) and English (/en).
| Names: site.home … and en.site.home …
*/
$siteRoutes = function () {
    Route::get('/', [PageController::class, 'show'])->defaults('page', 'home')->name('site.home');
    Route::get('/about', [PageController::class, 'show'])->defaults('page', 'about')->name('site.about');
    Route::get('/services', [PageController::class, 'show'])->defaults('page', 'services')->name('site.services');
    Route::get('/bride', [PageController::class, 'show'])->defaults('page', 'bride')->name('site.bride');
    Route::get('/contact', [PageController::class, 'show'])->defaults('page', 'contact')->name('site.contact');
};

Route::middleware(['locale:ar', 'maintenance', 'page.cache'])->group($siteRoutes);
Route::prefix('en')->name('en.')->middleware(['locale:en', 'english', 'maintenance', 'page.cache'])->group($siteRoutes);

// For search engines (always available, even in maintenance mode).
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

// Booking requests from the site forms (one endpoint for both languages; the form sends its locale).
// Excluded from CSRF in bootstrap/app.php because pages are served from the full-page cache.
Route::post('/booking', [BookingController::class, 'store'])->middleware(['maintenance', 'throttle:booking'])->name('site.booking.store');

/*
| Dashboard sign-in. The login path comes from settings (default "admin");
| changing it clears the route cache (see App\Support\Settings).
*/
$loginPath = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) settings('login.path', 'admin'))) ?: 'admin';

Route::middleware('admin.locale')->group(function () use ($loginPath) {
    Route::get($loginPath, [LoginController::class, 'show'])->name('login');
    Route::post($loginPath, [LoginController::class, 'attempt'])->name('login.attempt');
    Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
    Route::get('dashboard-language/{locale}', [LoginController::class, 'language'])->name('admin.language');

    if (settings('login.forgot', true)) {
        Route::get($loginPath.'/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
        Route::post($loginPath.'/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
        Route::get($loginPath.'/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
        Route::post($loginPath.'/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
    }
});
