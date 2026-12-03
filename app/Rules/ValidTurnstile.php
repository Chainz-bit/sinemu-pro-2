<?php

namespace App\Rules;

use App\Services\TurnstileService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidTurnstile implements ValidationRule
{
    public function __construct(private readonly ?string $remoteIp = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $service = app(TurnstileService::class);

        if (! $service->isEnabled()) {
            return;
        }

        if (! is_string($value) || trim($value) === '') {
            $fail('Silakan selesaikan verifikasi keamanan (CAPTCHA) terlebih dahulu.');

            return;
        }

        if (! $service->verify($value, $this->remoteIp ?? request()->ip())) {
            $fail('Verifikasi keamanan (CAPTCHA) gagal atau kedaluwarsa. Silakan coba lagi.');
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function rules(?string $remoteIp = null): array
    {
        return app(TurnstileService::class)->isEnabled()
            ? ['cf-turnstile-response' => ['required', 'string', new self($remoteIp)]]
            : [];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'cf-turnstile-response.required' => 'Silakan selesaikan verifikasi keamanan (CAPTCHA) terlebih dahulu.',
        ];
    }
}
