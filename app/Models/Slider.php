<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Slider extends Model
{
    use HasFactory, HasMedia;

    public const PAGE_HOME = 'home';
    public const PAGE_ABOUT = 'about';
    public const PAGE_COLLECTIONS = 'collections';
    public const PAGE_CATEGORIES = 'categories';
    public const PAGE_PRODUCTS = 'products';
    public const PAGE_CONTACT = 'contact';
    public const PAGE_GALLERY = 'gallery';

    public const LAYOUT_DEFAULT = 'default';
    public const LAYOUT_BANNER_1440_490 = 'banner_1440x490';
    public const LAYOUT_HERO_FULLSCREEN = 'hero_fullscreen';
    public const LAYOUT_COMPACT = 'compact';

    protected $fillable = [
        'page_key',
        'display_layout',
        'title_ar',
        'title_en',
        'subtitle_ar',
        'subtitle_en',
        'description_ar',
        'description_en',
        'button_text_ar',
        'button_text_en',
        'button_url',
        'is_active',
        'sort_order',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    /**
     * Core built-in frontend pages supported by the dynamic slider system.
     *
     * @return array<string, string>
     */
    public static function coreTargetPages(): array
    {
        return [
            self::PAGE_HOME => __('admin.page_home'),
            self::PAGE_ABOUT => __('admin.page_about'),
            self::PAGE_COLLECTIONS => __('admin.page_collections'),
            self::PAGE_CATEGORIES => __('admin.page_categories'),
            self::PAGE_PRODUCTS => __('admin.page_products'),
            self::PAGE_CONTACT => __('admin.page_contact'),
            self::PAGE_GALLERY => __('admin.page_gallery'),
        ];
    }

    /**
     * Supported display layouts / dimension presets for sliders.
     *
     * @return array<string, string>
     */
    public static function displayLayouts(): array
    {
        return [
            self::LAYOUT_DEFAULT => __('admin.slider_layout_default'),
            self::LAYOUT_BANNER_1440_490 => __('admin.slider_layout_banner_1440x490'),
            self::LAYOUT_HERO_FULLSCREEN => __('admin.slider_layout_hero_fullscreen'),
            self::LAYOUT_COMPACT => __('admin.slider_layout_compact'),
        ];
    }

    /**
     * Additional CMS pages discovered from the Pages module (excluding core pages already listed).
     *
     * @return array<string, string>
     */
    public static function customTargetPages(): array
    {
        try {
            if (! Schema::hasTable('pages')) {
                return [];
            }

            $coreKeys = array_keys(self::coreTargetPages());
            $customPages = [];

            foreach (Page::ordered()->get(['id', 'system_key', 'title_ar', 'title_en']) as $page) {
                if (! empty($page->system_key) && in_array($page->system_key, $coreKeys, true)) {
                    continue;
                }

                $key = self::resolvePageKey($page);
                $customPages[$key] = $page->title;
            }

            return $customPages;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Flat map of all supported target page keys => localized labels.
     *
     * @return array<string, string>
     */
    public static function targetPages(): array
    {
        return array_merge(self::coreTargetPages(), self::customTargetPages());
    }

    /**
     * Grouped map of target pages for clean dropdown rendering.
     *
     * @return array{core: array<string, string>, custom: array<string, string>}
     */
    public static function groupedTargetPages(): array
    {
        return [
            'core' => self::coreTargetPages(),
            'custom' => self::customTargetPages(),
        ];
    }

    /**
     * Allowed page_key values for validation.
     *
     * @return array<int, string>
     */
    public static function allowedPageKeys(): array
    {
        return array_keys(self::targetPages());
    }

    /**
     * Resolve the stable slider page_key for a CMS Page record.
     */
    public static function resolvePageKey(Page $page): string
    {
        return ! empty($page->system_key) ? $page->system_key : ('page:' . $page->id);
    }

    /**
     * Legacy pages relationship via pages.slider_id.
     */
    public function pages(): HasMany
    {
        return $this->hasMany(Page::class, 'slider_id');
    }

    /**
     * Localized headline accessor.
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
        return $locale === 'ar' ? ($this->subtitle_ar ?: $this->subtitle_en) : ($this->subtitle_en ?: $this->subtitle_ar);
    }

    /**
     * Localized description accessor (falls back to subtitle for legacy sliders).
     */
    public function getDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        $desc = $locale === 'ar'
            ? ($this->description_ar ?: $this->description_en)
            : ($this->description_en ?: $this->description_ar);

        return $desc ?: $this->subtitle;
    }

    /**
     * Localized target page label accessor.
     */
    public function getPageLabelAttribute(): string
    {
        $key = $this->page_key ?: self::PAGE_HOME;

        return self::targetPages()[$key] ?? $key;
    }

    /**
     * Localized button text accessor.
     */
    public function getButtonTextAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->button_text_ar ?: $this->button_text_en) : ($this->button_text_en ?: $this->button_text_ar);
    }

    /**
     * Scope for sliders assigned to a specific frontend page key.
     */
    public function scopeForTargetPage(Builder $query, string $pageKey): Builder
    {
        return $query->where('page_key', $pageKey);
    }

    /**
     * Scope for active sliders.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for currently running scheduled sliders.
     */
    public function scopeCurrent(Builder $query): Builder
    {
        $now = now();
        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }

    /**
     * Scope sorted by order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
