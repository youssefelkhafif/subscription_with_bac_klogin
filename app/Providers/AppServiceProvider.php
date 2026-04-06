<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        // @subscribed ... @endsubscribed
        Blade::directive('subscribed', function () {
            return "<?php if(auth()->check() && auth()->user()->hasActiveSubscription()): ?>";
        });

        Blade::directive('endsubscribed', function () {
            return "<?php endif; ?>";
        });

        // @notsubscribed ... @endnotsubscribed
        Blade::directive('notsubscribed', function () {
            return "<?php if(auth()->check() && !auth()->user()->hasActiveSubscription()): ?>";
        });

        Blade::directive('endnotsubscribed', function () {
            return "<?php endif; ?>";
        });
    }
}
