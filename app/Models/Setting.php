<?php

namespace App\Models;

use App\Services\SettingService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    public const CACHE_KEY = SettingService::CACHE_KEY;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    /**
     * Boot model to invalidate cache upon any modification.
     */
    protected static function booted(): void
    {
        static::saved(fn () => app(SettingService::class)->clearCache());
        static::deleted(fn () => app(SettingService::class)->clearCache());
    }

    /**
     * Retrieve a setting value by key by delegating to SettingService.
     */
    public static function get(string $key, mixed $default = null, ?string $locale = null): mixed
    {
        return app(SettingService::class)->get($key, $default, $locale);
    }

    /**
     * Store or update a setting by delegating to SettingService.
     */
    public static function set(string $key, mixed $value, string $group = 'general', ?string $type = null): self
    {
        return app(SettingService::class)->set($key, $value, $group, $type);
    }

    /**
     * Retrieve the dynamic public URL of the website brand logo.
     */
    public static function logoUrl(): ?string
    {
        return app(SettingService::class)->getLogoUrl();
    }
}
