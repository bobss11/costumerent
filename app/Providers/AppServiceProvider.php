<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Behind Render/Fly's TLS-terminating proxy the app sees plain HTTP,
        // so generated URLs (including form actions) would default to http://
        // and trigger the browser's "information is not secure" warning on
        // submit. Force HTTPS for all generated URLs in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
