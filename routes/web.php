<?php

use App\Http\Controllers\Site\PageController;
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

Route::middleware('locale:ar')->group($siteRoutes);
Route::prefix('en')->name('en.')->middleware(['locale:en', 'english'])->group($siteRoutes);
