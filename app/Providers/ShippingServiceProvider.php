<?php

namespace App\Providers;

use App\Services\Shipping\ColissimoService;
use App\Services\Shipping\ChronopostService;
use App\Services\Shipping\MondialRelayService;
use Illuminate\Support\ServiceProvider;

class ShippingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(ColissimoService::class, function ($app) {
            return new ColissimoService();
        });

        $this->app->singleton(ChronopostService::class, function ($app) {
            return new ChronopostService();
        });

        $this->app->singleton(MondialRelayService::class, function ($app) {
            return new MondialRelayService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
