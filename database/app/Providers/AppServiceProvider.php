<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // PENTING: Tambahan ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // KODE SAKTI: Memaksa HTTPS jika dibuka lewat Ngrok
        if (request()->header('X-Forwarded-Proto') === 'https') {
             URL::forceScheme('https');
        }
    }
}