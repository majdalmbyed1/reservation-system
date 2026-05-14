<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Config as FacadesConfig;
use Illuminate\Support\Facades\URL as FacadesURL;
use Illuminate\Support\ServiceProvider;
use PSpell\Config;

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
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url') . "/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        VerifyEmail::createUrlUsing(function (object $notifiable) {
            $verificationUrl = FacadesURL::temporarySignedRoute(
                'verification.verify',
                Carbon::now()->addMinutes(FacadesConfig::get('auth.verification.expire', 60)),
                [
                    'id' => $notifiable->getkey(),
                    'hash' => sha1($notifiable->getEmailForVerification())
                ]
            );
            return config('app.frontend_url') . "?verification_url=" . $verificationUrl;
        });
    }
}
