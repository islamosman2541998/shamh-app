<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Support\Settings::class);
        $this->app->scoped(\App\Support\SiteData::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // super-admin passes every permission check.
        \Illuminate\Support\Facades\Gate::before(fn ($user) => $user->hasRole('super-admin') ? true : null);

        \Illuminate\Support\Facades\RateLimiter::for('booking', fn (\Illuminate\Http\Request $request) => \Illuminate\Cache\RateLimiting\Limit::perMinute(5)
            ->by($request->ip())
            ->response(fn () => response()->json(['ok' => false, 'message' => __('site.booking.too_many', [], in_array($request->input('locale'), ['ar', 'en'], true) ? $request->input('locale') : 'ar')], 429)));

        \Illuminate\Support\Facades\View::composer(['site.*', 'errors::*', 'errors.*'], function ($view) {
            $data = app(\App\Support\SiteData::class);
            $view->with('headerMenu', $data->menu('header'))->with('footerMenu', $data->menu('footer'))->with('site', $data);
        });
    }
}
