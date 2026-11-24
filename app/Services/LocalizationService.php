<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class LocalizationService
{
    public const SUPPORTED_LOCALES = ['ar', 'en'];
    public const DEFAULT_LOCALE = 'ar';

    public function __construct(
        protected ?SettingService $settingService = null
    ) {
        $this->settingService = $settingService ?? app(SettingService::class);
    }

    /**
     * Check if given locale code is supported.
     */
    public function isSupported(?string $locale): bool
    {
        if (empty($locale)) {
            return false;
        }

        return in_array(strtolower(trim($locale)), self::SUPPORTED_LOCALES, true);
    }

    /**
     * Return metadata of all supported locales.
     *
     * @return array<string, array<string, string>>
     */
    public function getSupportedLocales(): array
    {
        return [
            'ar' => [
                'code' => 'ar',
                'name' => 'العربية',
                'native' => 'العربية',
                'dir' => 'rtl',
                'flag' => '🇸🇦',
            ],
            'en' => [
                'code' => 'en',
                'name' => 'English',
                'native' => 'English',
                'dir' => 'ltr',
                'flag' => '🇺🇸',
            ],
        ];
    }

    /**
     * Determine default locale from Project Settings, falling back to app configuration.
     */
    public function getDefaultLocale(): string
    {
        try {
            $configured = $this->settingService->get('default_locale', config('app.locale', self::DEFAULT_LOCALE));
        } catch (\Throwable) {
            $configured = config('app.locale', self::DEFAULT_LOCALE);
        }

        if (is_string($configured) && $this->isSupported($configured)) {
            return strtolower($configured);
        }

        return self::DEFAULT_LOCALE;
    }

    /**
     * Get current application locale.
     */
    public function getCurrentLocale(): string
    {
        $current = App::getLocale();

        return $this->isSupported($current) ? $current : $this->getDefaultLocale();
    }

    /**
     * Get reading direction for given or current locale.
     */
    public function getDirection(?string $locale = null): string
    {
        $target = $locale ?: $this->getCurrentLocale();

        return strtolower($target) === 'ar' ? 'rtl' : 'ltr';
    }

    /**
     * Check if given or current locale is RTL.
     */
    public function isRtl(?string $locale = null): bool
    {
        return $this->getDirection($locale) === 'rtl';
    }

    /**
     * Check if given or current locale is LTR.
     */
    public function isLtr(?string $locale = null): bool
    {
        return $this->getDirection($locale) === 'ltr';
    }

    /**
     * Set the application and Carbon locale if supported.
     */
    public function setLocale(string $locale): bool
    {
        $code = strtolower(trim($locale));

        if (! $this->isSupported($code)) {
            return false;
        }

        App::setLocale($code);

        try {
            Carbon::setLocale($code);
        } catch (\Throwable) {
            // Safe fallback if locale resource missing in Carbon
        }

        return true;
    }

    /**
     * Get localized slug for a model having slug_ar and slug_en.
     */
    public function getLocalizedSlug(Model $model, ?string $locale = null): string
    {
        $loc = $locale ?: $this->getCurrentLocale();

        if ($loc === 'ar') {
            return (string) ($model->slug_ar ?: $model->slug_en);
        }

        return (string) ($model->slug_en ?: $model->slug_ar);
    }
}
