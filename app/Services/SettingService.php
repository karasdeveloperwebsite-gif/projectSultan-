<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public const CACHE_KEY = 'site_settings_all_dict';
    public const CACHE_TTL = 86400; // 24 hours

    /**
     * In-memory cache for the current request lifecycle.
     *
     * @var array<string, mixed>|null
     */
    protected ?array $memoryCache = null;

    /**
     * Retrieve all settings as key => raw_value dictionary from cache.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if ($this->memoryCache !== null) {
            return $this->memoryCache;
        }

        $this->memoryCache = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Setting::query()->pluck('value', 'key')->all();
        });

        return $this->memoryCache;
    }

    /**
     * Retrieve a setting value by key with optional fallback and locale resolution.
     */
    public function get(string $key, mixed $default = null, ?string $locale = null): mixed
    {
        $settings = $this->all();

        if (!array_key_exists($key, $settings)) {
            return $default;
        }

        $val = $settings[$key];

        if ($val === null) {
            return $default;
        }

        // Decode JSON for complex or bilingual settings
        $decoded = json_decode((string) $val, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $targetLocale = $locale ?: app()->getLocale();

            if (isset($decoded[$targetLocale])) {
                return $decoded[$targetLocale];
            }

            if (isset($decoded['ar']) || isset($decoded['en'])) {
                return $decoded['ar'] ?? $decoded['en'] ?? $decoded;
            }

            return $decoded;
        }

        return $val ?? $default;
    }

    /**
     * Get the raw value stored in database without locale resolution or JSON decoding.
     */
    public function getRaw(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }

    /**
     * Store or update a setting and invalidate cache.
     */
    public function set(string $key, mixed $value, string $group = 'general', ?string $type = null): Setting
    {
        $storedValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value;
        $resolvedType = $type ?: (is_array($value) ? 'json' : (is_bool($value) ? 'boolean' : 'string'));

        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $storedValue,
                'group' => $group,
                'type' => $resolvedType,
            ]
        );

        $this->clearCache();

        return $setting;
    }

    /**
     * Set multiple settings at once and invalidate cache once.
     *
     * @param array<string, mixed> $settings
     */
    public function setMany(array $settings, string $group = 'general'): void
    {
        foreach ($settings as $key => $value) {
            $storedValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value;
            $resolvedType = is_array($value) ? 'json' : (is_bool($value) ? 'boolean' : 'string');

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $storedValue,
                    'group' => $group,
                    'type' => $resolvedType,
                ]
            );
        }

        $this->clearCache();
    }

    /**
     * Check if a setting key exists.
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->all());
    }

    /**
     * Remove a setting and invalidate cache.
     */
    public function forget(string $key): bool
    {
        $deleted = (bool) Setting::where('key', $key)->delete();
        $this->clearCache();

        return $deleted;
    }

    /**
     * Get typed boolean setting value.
     */
    public function getBool(string $key, bool $default = false): bool
    {
        $val = $this->get($key, $default);
        if (is_bool($val)) {
            return $val;
        }

        return in_array(strtolower((string) $val), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Get typed integer setting value.
     */
    public function getInt(string $key, int $default = 0): int
    {
        $val = $this->get($key, $default);

        return is_numeric($val) ? (int) $val : $default;
    }

    /**
     * Get typed string setting value with locale resolution.
     */
    public function getString(string $key, string $default = '', ?string $locale = null): string
    {
        $val = $this->get($key, $default, $locale);

        return is_string($val) ? $val : (string) $val;
    }

    /**
     * Retrieve all settings belonging to a specific group.
     *
     * @return array<string, mixed>
     */
    public function allByGroup(string $group): array
    {
        return Setting::query()
            ->where('group', $group)
            ->get()
            ->mapWithKeys(fn (Setting $setting) => [$setting->key => $this->get($setting->key)])
            ->all();
    }

    /**
     * Invalidate both in-memory and storage cache.
     */
    public function clearCache(): void
    {
        $this->memoryCache = null;
        Cache::forget(self::CACHE_KEY);
    }
}
