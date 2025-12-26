<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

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
    Config::set('services.midtrans.is_production', false);
    Config::set('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY'));
    Config::set('services.midtrans.client_key', env('MIDTRANS_CLIENT_KEY'));
    }
}
