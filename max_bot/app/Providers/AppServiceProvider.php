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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Telegram handlers
        // if (app()->bound('nutgram')) {
        //     $telegramController = app(TelegramController::class);
        //     $telegramController->registerHandlers();
        // }
    }
}
