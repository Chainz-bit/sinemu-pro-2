@props(['theme' => 'light', 'errorClass' => 'field-error'])

@php
    $turnstile = app(\App\Services\TurnstileService::class);
@endphp

@if ($turnstile->isEnabled())
    @once
        @push('scripts')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endpush
    @endonce

    <div class="field-group turnstile-field" style="margin: 0.75rem 0;">
        @if ($turnstile->siteKey() !== '')
            <div class="cf-turnstile" data-sitekey="{{ $turnstile->siteKey() }}" data-theme="{{ $theme }}" data-language="id" data-size="flexible"></div>
        @else
            <p class="{{ $errorClass }}">Konfigurasi CAPTCHA (TURNSTILE_SITE_KEY) belum diisi.</p>
        @endif

        @error('cf-turnstile-response')
            <p class="{{ $errorClass }}" id="turnstile-error">{{ $message }}</p>
        @enderror
    </div>
@endif
