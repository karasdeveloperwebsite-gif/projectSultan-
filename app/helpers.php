<?php

use App\Services\LocalizationService;
use Illuminate\Database\Eloquent\Model;

if (! function_exists('current_locale')) {
    /**
     * Get current application locale.
     */
    function current_locale(): string
    {
        return app(LocalizationService::class)->getCurrentLocale();
    }
}

if (! function_exists('current_direction')) {
    /**
     * Get direction for current or given locale.
     */
    function current_direction(?string $locale = null): string
    {
        return app(LocalizationService::class)->getDirection($locale);
    }
}

if (! function_exists('is_rtl')) {
    /**
     * Check if current or given locale is RTL.
     */
    function is_rtl(?string $locale = null): bool
    {
        return app(LocalizationService::class)->isRtl($locale);
    }
}

if (! function_exists('is_ltr')) {
    /**
     * Check if current or given locale is LTR.
     */
    function is_ltr(?string $locale = null): bool
    {
        return app(LocalizationService::class)->isLtr($locale);
    }
}

if (! function_exists('supported_locales')) {
    /**
     * Get supported locales metadata.
     */
    function supported_locales(): array
    {
        return app(LocalizationService::class)->getSupportedLocales();
    }
}

if (! function_exists('localized_slug')) {
    /**
     * Get localized slug of a model.
     */
    function localized_slug(Model $model, ?string $locale = null): string
    {
        return app(LocalizationService::class)->getLocalizedSlug($model, $locale);
    }
}

if (! function_exists('alternate_url')) {
    /**
     * Get alternate URL for given or opposite locale.
     */
    function alternate_url(?string $locale = null): string
    {
        return app(LocalizationService::class)->getAlternateUrl($locale);
    }
}

if (! function_exists('whatsapp_url')) {
    /**
     * Get WhatsApp general inquiry URL.
     */
    function whatsapp_url(?string $locale = null): ?string
    {
        return app(\App\Services\WhatsAppService::class)->generalInquiryUrl($locale);
    }
}

if (! function_exists('setting')) {
    /**
     * Get a setting value by key with optional default.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::get($key, $default);
    }
}

