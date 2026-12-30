<?php

namespace App\Providers;

use App\Auth\FallbackEloquentUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        View::share('dbOffline', false);

        Auth::provider('fallback-eloquent', function ($app, array $config) {
            return new FallbackEloquentUserProvider($app['hash'], $config['model']);
        });
    }
}
