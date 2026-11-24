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

    /**
     * Generate alternate URL for given or opposite locale, preserving current route and query parameters.
     */
    public function getAlternateUrl(?string $targetLocale = null): string
    {
        $currentLocale = $this->getCurrentLocale();
        $target = $targetLocale ?: ($currentLocale === 'ar' ? 'en' : 'ar');

        if (! $this->isSupported($target)) {
            $target = self::DEFAULT_LOCALE;
        }

        try {
            $currentRoute = request()->route();
            if ($currentRoute) {
                $routeName = $currentRoute->getName();
                if ($routeName) {
                    $parameters = $currentRoute->parameters();
                    $parameters['locale'] = $target;

                    // Automatically resolve alternate localized slug for detail pages
                    if (!empty($parameters['slug'])) {
                        if ($routeName === 'frontend.products.show') {
                            $product = \App\Models\Product::where('slug_ar', $parameters['slug'])
                                ->orWhere('slug_en', $parameters['slug'])
                                ->first();

                            if ($product) {
                                $parameters['slug'] = $target === 'ar'
                                    ? ($product->slug_ar ?: $product->slug_en)
                                    : ($product->slug_en ?: $product->slug_ar);
                            }
                        } elseif ($routeName === 'frontend.categories.show') {
                            $category = \App\Models\Category::where('slug_ar', $parameters['slug'])
                                ->orWhere('slug_en', $parameters['slug'])
                                ->first();

                            if ($category) {
                                $parameters['slug'] = $target === 'ar'
                                    ? ($category->slug_ar ?: $category->slug_en)
                                    : ($category->slug_en ?: $category->slug_ar);
                            }
                        } elseif ($routeName === 'frontend.collections.show') {
                            $collection = \App\Models\Collection::where('slug_ar', $parameters['slug'])
                                ->orWhere('slug_en', $parameters['slug'])
                                ->first();

                            if ($collection) {
                                $parameters['slug'] = $target === 'ar'
                                    ? ($collection->slug_ar ?: $collection->slug_en)
                                    : ($collection->slug_en ?: $collection->slug_ar);
                            }
                        } elseif ($routeName === 'frontend.pages.show') {
                            $page = \App\Models\Page::where('slug_ar', $parameters['slug'])
                                ->orWhere('slug_en', $parameters['slug'])
                                ->first();

                            if ($page) {
                                $parameters['slug'] = $target === 'ar'
                                    ? ($page->slug_ar ?: $page->slug_en)
                                    : ($page->slug_en ?: $page->slug_ar);
                            }
                        }
                    }

                    $queryString = request()->getQueryString();
                    $url = route($routeName, $parameters);

                    return $queryString ? $url . '?' . $queryString : $url;
                }
            }
        } catch (\Throwable) {
            // Fallback safely to target locale home
        }

        try {
            return route('frontend.home', ['locale' => $target]);
        } catch (\Throwable) {
            return url('/' . $target);
        }
    }
}
