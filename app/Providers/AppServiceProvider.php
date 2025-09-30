<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\IFixerService::class,
            \App\Services\FixerService::class
        );

    $this->app->bind(
        \App\Repositories\ConversionRepositoryInterface::class,
        \App\Repositories\ConversionRepository::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
