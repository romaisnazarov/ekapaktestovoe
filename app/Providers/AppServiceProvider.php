<?php

namespace App\Providers;

use App\Events\OrderConfirmed;
use App\Listeners\ExportOrderOnConfirmed;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;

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
        Event::listen(
            OrderConfirmed::class,
            ExportOrderOnConfirmed::class,
        );
    }
}
