<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class RateLimitServiceProvider extends ServiceProvider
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
        /*
        |--------------------------------------------------------------------------
        | Login
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by(
                    strtolower($request->input('email')) .
                        '|' .
                        $request->ip()
                );
        });

        RateLimiter::for('cashier-login', function (Request $request) {
            return Limit::perMinute(5)
                ->by(
                    strtolower(trim($request->input('store_code', ''))) .
                        '|' .
                        $request->ip()
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Register
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(3)
                ->by($request->ip());
        });

        /*
        |--------------------------------------------------------------------------
        | Checkout
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(60)
                ->by(
                    'user:' . ($request->user()?->id ?? $request->ip())
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Verify Email
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('verify-email', function (Request $request) {
            return Limit::perMinute(5)
                ->by(
                    strtolower(trim($request->input('email', ''))) .
                        '|' .
                        $request->ip()
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Resend Email OTP
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('resend-otp', function (Request $request) {
            return Limit::perMinutes(5, 2)
                ->by(
                    strtolower(trim($request->input('email', ''))) .
                        '|' .
                        $request->ip()
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Verify Password Reset OTP
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('verify-password-reset', function (Request $request) {
            $email = session('password_reset_email', '');

            return Limit::perMinute(5)
                ->by(
                    $email . '|' . $request->ip()
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Resend Password Reset OTP
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('resend-password-reset', function (Request $request) {
            $email = session('password_reset_email', '');

            return Limit::perMinutes(5, 2)
                ->by(
                    $email . '|' . $request->ip()
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Reset Password
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('reset-password', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip());
        });
    }
}
