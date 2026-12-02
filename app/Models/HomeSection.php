<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    use HasFactory, HasMedia;

    public const TYPE_HERO_SLIDER = 'hero_slider';
    public const TYPE_BRAND_STORY = 'brand_story';
    public const TYPE_FEATURED_COLLECTIONS = 'featured_collections';
    public const TYPE_FEATURED_PRODUCTS = 'featured_products';
    public const TYPE_LATEST_PRODUCTS = 'latest_products';
    public const TYPE_CATEGORIES = 'categories';
    public const TYPE_GALLERY = 'gallery';
    public const TYPE_CUSTOM_CONTENT = 'custom_content';
    public const TYPE_WHY_US = 'why_us';

    /**
     * Core system section keys required by other platform modules (e.g. Sliders).
     */
    public const REQUIRED_SECTION_KEYS = [
        'hero_slider',
    ];

    protected $fillable = [
        'section_key',
        'title_ar',
        'title_en',
        'configuration',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'configuration' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Resolve the section type from configuration or section_key fallback.
     */
    public function getTypeAttribute(): string
    {
        if (!empty($this->configuration['type'])) {
            return $this->configuration['type'];
        }

        return match ($this->section_key) {
            'hero_slider' => self::TYPE_HERO_SLIDER,
            'brand_story' => self::TYPE_BRAND_STORY,
            'featured_collections' => self::TYPE_FEATURED_COLLECTIONS,
            'featured_products' => self::TYPE_FEATURED_PRODUCTS,
            'craftsmanship_gallery' => self::TYPE_GALLERY,
            'latest_products' => self::TYPE_LATEST_PRODUCTS,
            'categories' => self::TYPE_CATEGORIES,
            'custom_content' => self::TYPE_CUSTOM_CONTENT,
            'why_us' => self::TYPE_WHY_US,
            default => self::TYPE_CUSTOM_CONTENT,
        };
    }

    /**
     * Map section type to corresponding frontend Blade component name.
     */
    public function getViewComponentAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_HERO_SLIDER => 'hero-slider',
            self::TYPE_BRAND_STORY => 'brand-story',
            self::TYPE_FEATURED_COLLECTIONS => 'featured-collections',
            self::TYPE_FEATURED_PRODUCTS => 'featured-products',
            self::TYPE_LATEST_PRODUCTS => 'latest-products',
            self::TYPE_CATEGORIES => 'categories',
            self::TYPE_GALLERY => 'gallery',
            self::TYPE_CUSTOM_CONTENT => 'custom-content',
            self::TYPE_WHY_US => 'why-us',
            default => 'custom-content',
        };
    }

    /**
     * Localized section title accessor.
     */
    public function getTitleAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    /**
     * Localized subtitle accessor.
     */
    public function getSubtitleAttribute(): ?string
    {
        $locale = app()->getLocale();
        $subAr = $this->configuration['subtitle_ar'] ?? $this->configuration['subtitle'] ?? null;
        $subEn = $this->configuration['subtitle_en'] ?? $this->configuration['subtitle'] ?? null;

        return $locale === 'ar' ? ($subAr ?: $subEn) : ($subEn ?: $subAr);
    }

    /**
     * Localized content / body accessor.
     */
    public function getContentAttribute(): ?string
    {
        $locale = app()->getLocale();
        $contentAr = $this->configuration['content_ar'] ?? $this->configuration['description_ar'] ?? null;
        $contentEn = $this->configuration['content_en'] ?? $this->configuration['description_en'] ?? null;

        return $locale === 'ar' ? ($contentAr ?: $contentEn) : ($contentEn ?: $contentAr);
    }

    /**
     * Localized button text accessor.
     */
    public function getButtonTextAttribute(): ?string
    {
        $locale = app()->getLocale();
        $btnAr = $this->configuration['button_text_ar'] ?? $this->configuration['button_text'] ?? null;
        $btnEn = $this->configuration['button_text_en'] ?? $this->configuration['button_text'] ?? null;

        return $locale === 'ar' ? ($btnAr ?: $btnEn) : ($btnEn ?: $btnAr);
    }

    /**
     * Button URL accessor.
     */
    public function getButtonUrlAttribute(): ?string
    {
        return $this->configuration['button_url'] ?? null;
    }

    /**
     * Background style accessor ('light_ivory', 'warm_sand', 'charcoal_dark', 'white').
     */
    public function getBackgroundStyleAttribute(): string
    {
        return $this->configuration['background_style'] ?? 'light_ivory';
    }

    /**
     * Image URL accessor resolving primary media, configuration, or legacy fallback.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->primaryImage?->url
            ?? $this->media->first()?->url
            ?? $this->configuration['image_url']
            ?? null;
    }

    /**
     * Determine whether this section is required by other system components.
     */
    public function isSystemRequired(): bool
    {
        return in_array($this->section_key, self::REQUIRED_SECTION_KEYS, true);
    }

    /**
     * Determine whether this section can be safely deleted.
     */
    public function canBeDeleted(): bool
    {
        return ! $this->isSystemRequired();
    }

    /**
     * Scope for active sections.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope sorted by order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
