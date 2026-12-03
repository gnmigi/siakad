<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Get Turnstile secret key from config
        $secretKey = config('turnstile.turnstile_secret_key') ?? config('turnstile.secret_key');

        // If no secret key configured, skip validation
        if (empty($secretKey)) {
            Log::warning('Turnstile validation skipped: No secret key configured');
            return;
        }

        // If no response token provided, fail validation
        if (empty($value)) {
            $fail('Verifikasi captcha belum selesai. Silakan tunggu hingga centang selesai atau muat ulang captcha.');
            return;
        }

        try {
            // Verify with Cloudflare Turnstile API using short connect/request timeout
            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->asForm()
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secretKey,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);

            if ($response->failed()) {
                Log::warning('Turnstile API returned non-2xx HTTP status', [
                    'status' => $response->status(),
                    'ip' => request()->ip(),
                ]);

                $fail('Layanan verifikasi Cloudflare sedang gangguan sementara. Silakan muat ulang captcha dan coba lagi.');
                return;
            }

            $result = $response->json();

            // Check if verification was successful
            if (!isset($result['success']) || !$result['success']) {
                $errorCodes = $result['error-codes'] ?? [];

                Log::warning('Turnstile verification failed', [
                    'error_codes' => $errorCodes,
                    'response' => $result,
                    'ip' => request()->ip(),
                ]);

                $fail($this->resolveErrorMessage($errorCodes));
                return;
            }

            Log::info('Turnstile verification successful', [
                'ip' => request()->ip(),
            ]);
        } catch (\Exception $e) {
            Log::error('Turnstile verification error: ' . $e->getMessage(), [
                'ip' => request()->ip(),
            ]);

            // Fail-closed for security, with actionable user guidance
            $fail('Koneksi server ke layanan verifikasi Cloudflare sedang lambat atau terputus. Silakan coba lagi beberapa saat.');
        }
    }

    /**
     * Map Cloudflare Turnstile error codes to clear troubleshooting messages.
     */
    private function resolveErrorMessage(array $errorCodes): string
    {
        if (in_array('timeout-or-duplicate', $errorCodes, true)) {
            return 'Sesi verifikasi captcha sudah kedaluwarsa atau sudah digunakan. Silakan klik "Muat Ulang Captcha" dan coba lagi.';
        }

        if (in_array('invalid-input-response', $errorCodes, true)) {
            return 'Token verifikasi captcha tidak valid. Silakan klik "Muat Ulang Captcha" dan coba lagi.';
        }

        if (in_array('missing-input-secret', $errorCodes, true) || in_array('invalid-input-secret', $errorCodes, true)) {
            return 'Konfigurasi captcha pada server bermasalah. Silakan hubungi administrator.';
        }

        return 'Verifikasi captcha gagal. Pastikan AdBlocker/VPN tidak memblokir Cloudflare, lalu klik "Muat Ulang Captcha".';
    }
}
