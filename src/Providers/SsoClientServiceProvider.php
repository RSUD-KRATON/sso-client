<?php

namespace RsudKraton\SsoClient\Providers;

use Illuminate\Support\ServiceProvider;

class SsoClientServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Merge konfigurasi secara otomatis
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/sso-client.php', 'sso-client'
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Publish file konfigurasi saat perintah vendor:publish dijalankan
        $this->publishes([
            __DIR__ . '/../../config/sso-client.php' => config_path('sso-client.php'),
        ], 'sso-client-config');

        // Memuat file routes yang berisi /sso/login dan /sso/callback
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
