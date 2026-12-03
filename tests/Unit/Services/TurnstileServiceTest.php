<?php

namespace Tests\Unit\Services;

use App\Rules\ValidTurnstile;
use App\Services\TurnstileService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class TurnstileServiceTest extends TestCase
{
    public function test_disabled_turnstile_bypasses_verification_and_returns_empty_rules(): void
    {
        Config::set('services.turnstile.enabled', false);
        Config::set('services.turnstile.secret_key', '');

        $service = new TurnstileService;

        $this->assertFalse($service->isEnabled());
        $this->assertTrue($service->verify(null, '127.0.0.1'));
        $this->assertSame([], ValidTurnstile::rules('127.0.0.1'));
    }

    public function test_enabled_turnstile_verifies_valid_token_with_cloudflare(): void
    {
        Config::set('services.turnstile.enabled', true);
        Config::set('services.turnstile.secret_key', 'test-secret-key');
        Config::set('services.turnstile.timeout', 10);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $service = new TurnstileService;

        $this->assertTrue($service->verify('valid-token-123', '203.0.113.10'));

        Http::assertSent(function ($request) {
            return $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
                && $request['secret'] === 'test-secret-key'
                && $request['response'] === 'valid-token-123'
                && $request['remoteip'] === '203.0.113.10';
        });
    }

    public function test_enabled_turnstile_fails_on_rejected_empty_or_unconfigured_secret(): void
    {
        Config::set('services.turnstile.enabled', true);
        Config::set('services.turnstile.secret_key', '');

        $service = new TurnstileService;
        $this->assertFalse($service->verify('some-token', '127.0.0.1'));

        Config::set('services.turnstile.secret_key', 'test-secret-key');
        $this->assertFalse($service->verify('   ', '127.0.0.1'));

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $this->assertFalse($service->verify('bad-token', '127.0.0.1'));
    }

    public function test_valid_turnstile_rule_fails_with_expected_message_when_verification_fails(): void
    {
        Config::set('services.turnstile.enabled', true);
        Config::set('services.turnstile.secret_key', 'test-secret-key');

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['timeout-or-duplicate'],
            ], 200),
        ]);

        $validator = Validator::make(
            ['cf-turnstile-response' => 'expired-token'],
            ValidTurnstile::rules('127.0.0.1'),
            ValidTurnstile::messages()
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'Verifikasi keamanan (CAPTCHA) gagal atau kedaluwarsa. Silakan coba lagi.',
            $validator->errors()->first('cf-turnstile-response')
        );
    }
}
