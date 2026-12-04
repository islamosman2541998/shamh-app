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
        \Illuminate\Support\Facades\View::composer(['site.*', 'errors::*', 'errors.*'], function ($view) {
            $data = app(\App\Support\SiteData::class);
            $view->with('headerMenu', $data->menu('header'))->with('footerMenu', $data->menu('footer'))->with('site', $data);
        });
    }
}
