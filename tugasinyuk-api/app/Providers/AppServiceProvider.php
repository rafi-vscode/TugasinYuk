<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config; // <--- Tambahkan ini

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
        // --- PAKSA KONFIGURASI COOKIE UNTUK LOCALHOST ---
        // Ini memastikan cookie sesi tersimpan meskipun .env bermasalah
        
        Config::set('session.domain', null);         // Biarkan null untuk localhost
        Config::set('session.secure', false);        // False karena http (bukan https)
        Config::set('session.same_site', 'lax');     // Lax wajib untuk SPA
        Config::set('session.http_only', true);      // Keamanan standar
        // ------------------------------------------------
    }
}