<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    private const VERIFY_ENDPOINT = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function isEnabled(): bool
    {
        return (bool) config('services.turnstile.enabled', false);
    }

    public function siteKey(): string
    {
        return trim((string) config('services.turnstile.site_key', ''));
    }

    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        if (! $this->isEnabled()) {
            return true;
        }

        $secretKey = trim((string) config('services.turnstile.secret_key', ''));
        if ($secretKey === '') {
            Log::warning('TurnstileService: TURNSTILE_SECRET_KEY tidak dikonfigurasi.');

            return false;
        }

        $token = trim((string) ($token ?? ''));
        if ($token === '') {
            return false;
        }

        $payload = [
            'secret' => $secretKey,
            'response' => $token,
        ];

        $remoteIp = trim((string) ($remoteIp ?? ''));
        if ($remoteIp !== '') {
            $payload['remoteip'] = $remoteIp;
        }

        try {
            $response = Http::asForm()
                ->timeout((int) config('services.turnstile.timeout', 10))
                ->post(self::VERIFY_ENDPOINT, $payload);

            if ($response->successful() && $response->json('success') === true) {
                return true;
            }

            Log::warning('TurnstileService: verifikasi gagal', [
                'status' => $response->status(),
                'error_codes' => $response->json('error-codes', []),
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('TurnstileService: exception saat verifikasi', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
