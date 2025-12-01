<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;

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
// ...
    ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
        // Ganti 'http://frontend.app/reset-password' dengan URL frontend Anda
        return env('FRONTEND_URL') . '/reset-password?token=' . $token . '&email=' . $notifiable->getEmailForPasswordReset();
    });
    // ...
    }
}
