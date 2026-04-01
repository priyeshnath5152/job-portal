<?php

namespace App\Providers;

use App\Events\UserRegistered;
use App\Listeners\SendWelcomeEmail;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
// use Symfony\Contracts\EventDispatcher\Event;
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
        Schema::defaultStringLength(191);

        Event::listen(
            UserRegistered::class,
            SendWelcomeEmail::class
        );
    }
}
