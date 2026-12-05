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
        // One SiteData (with its memoised queries) per HTTP request.
        $this->app->bind(\App\Support\SiteData::class, function ($app) {
            $request = $app['request'];

            return $request->attributes->get('siteData') ?? tap(new \App\Support\SiteData, fn ($d) => $request->attributes->set('siteData', $d));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($proxies = config('shamh.trusted_proxies')) {
            \Illuminate\Http\Middleware\TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }

        // super-admin passes every permission check.
        \Illuminate\Support\Facades\Gate::before(function ($user) {
            if (! $user->is_active) {
                return false; // a switched-off account has no permission at all
            }

            return $user->hasRole('super-admin') ? true : null;
        });
        // Livewire actions skip route middleware; ensureCan() refuses switched-off accounts on every write.

        \Illuminate\Support\Facades\RateLimiter::for('booking', fn (\Illuminate\Http\Request $request) => \Illuminate\Cache\RateLimiting\Limit::perMinute(5)
            ->by($request->ip())
            ->response(fn () => response()->json(['ok' => false, 'message' => __('site.booking.too_many', [], in_array($request->input('locale'), ['ar', 'en'], true) ? $request->input('locale') : 'ar')], 429)));

        \Illuminate\Support\Facades\View::composer(['site.*', 'errors::*', 'errors.*'], function ($view) {
            $data = app(\App\Support\SiteData::class);
            $view->with('headerMenu', $data->menu('header'))->with('footerMenu', $data->menu('footer'))->with('site', $data);
        });
    }
}
