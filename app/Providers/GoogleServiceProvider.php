<?php

namespace App\Providers;

use App\Models\Google;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class GoogleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $googleConfig = Google::first();
        if ($googleConfig) {
            Config::set('services.google.client_id', $googleConfig->client_id);
            Config::set('services.google.client_secret', $googleConfig->secret_key);
            // Set redirect URI dynamically - this is crucial for OAuth callback
            Config::set('services.google.redirect', url('/auth/google-callback'));
        }
    }
}
