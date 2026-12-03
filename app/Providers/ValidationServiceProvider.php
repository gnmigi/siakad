<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use App\Rules\TurnstileRule;

class ValidationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register custom Turnstile validation rule
        Validator::extend('turnstile', function ($attribute, $value, $parameters, $validator) {
            $rule = new TurnstileRule();
            $passes = true;
            $failMessage = null;

            $rule->validate($attribute, $value, function ($message) use (&$passes, &$failMessage) {
                $passes = false;
                $failMessage = $message;
            });

            if (!$passes && $failMessage) {
                $validator->setCustomMessages(["{$attribute}.turnstile" => $failMessage]);
            }

            return $passes;
        });

        // Set custom error message fallback for turnstile validation
        Validator::replacer('turnstile', function ($message, $attribute, $rule, $parameters) {
            return $message ?: 'Verifikasi captcha tidak valid. Silakan muat ulang captcha dan coba lagi.';
        });
    }
}
