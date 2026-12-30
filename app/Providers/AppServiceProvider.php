<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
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
        // Verify Email Notification
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verify Email Address')
                ->view('email.verify-email', [
                    'user' => $notifiable,
                    'url'  => $url,
                ]);
        });

        // Reset Password Notification
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
    
            return (new MailMessage)
                ->subject('Reset Password Your Account')
                ->view('email.reset-password', [
                    'user' => $notifiable,
                    'url'  => $url,
                ]);
        });

        // Hak Akses
        Gate::define('admin', fn ($user) => $user->role === 'admin');
    }

}
