<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Dusk\DuskServiceProvider;
use App\Services\HistoryService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Daftarkan Laravel Dusk hanya saat environment local/testing
        if ($this->app->environment('local', 'testing')) {
            $this->app->register(DuskServiceProvider::class);
        }

        // Registrasi HistoryService sebagai singleton
        $this->app->singleton(HistoryService::class, function ($app) {
            return new HistoryService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tempat untuk konfigurasi atau binding tambahan saat aplikasi di-boot
    }
}
