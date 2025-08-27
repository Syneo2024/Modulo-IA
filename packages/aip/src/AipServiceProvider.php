<?php

namespace Aip;

use Illuminate\Support\ServiceProvider;

class AipServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // For now, we don't need to register anything in the container.
    }
}
