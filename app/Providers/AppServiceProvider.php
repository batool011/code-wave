<?php

namespace App\Providers;

use App\Models\Service;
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
        // Footer service links on every page
        View::composer('partials.footer', function ($view) {
            static $services = null;
            $services ??= rescue(fn () => Service::active()->ordered()->take(5)->get(), collect(), false);
            $view->with('footerServices', $services);
        });
    }
}
