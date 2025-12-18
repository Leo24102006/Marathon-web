<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Pagination\Paginator; // <--- 1. AJOUT IMPORTANT ICI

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
        // <--- 2. AJOUT IMPORTANT ICI (Répare les flèches géantes)
        Paginator::useBootstrapFive();

        // Ton code existant pour Fortify (On le garde !)
        Fortify::loginView(function () {
            return view('auth.login');
        });
        Fortify::registerView(function () {
            return view('auth.register');
        });
    }
}