<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\Registration;
use App\Observers\EventObserver;
use App\Observers\RegistrationObserver;
use Illuminate\Support\ServiceProvider;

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
        Event::observe(EventObserver::class);
        Registration::observe(RegistrationObserver::class);
    }
}
