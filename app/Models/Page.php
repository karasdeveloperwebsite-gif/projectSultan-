<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    use HasFactory, HasMedia;

    public const SYSTEM_HOME = 'home';
    public const SYSTEM_ABOUT = 'about';
    public const SYSTEM_CONTACT = 'contact';
    public const SYSTEM_SIZE_GUIDE = 'size_guide';
    public const SYSTEM_PRIVACY = 'privacy_policy';
    public const SYSTEM_TERMS = 'terms_conditions';

    protected $fillable = [
        'system_key',
        'title_ar',
        'title_en',
        'slug_ar',
        'slug_en',
        'content_ar',
        'content_en',
        'meta_title_ar',
        'meta_title_en',
        'meta_description_ar',
        'meta_description_en',
        'status',
        'published_at',
        'show_in_nav',
        'sort_order',
        'slider_id',
        'show_slider',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'show_in_nav' => 'boolean',
            'show_slider' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Relationship to dynamic sections for the Page Builder.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->ordered();
    }

    /**
     * Relationship to active dynamic sections only.
     */
    public function activeSections(): HasMany
    {
        return $this->hasMany(PageSection::class)->active()->ordered();
    }

    /**
     * Relationship to optional hero slider banner.
     */
    public function slider(): BelongsTo
    {
        return $this->belongsTo(Slider::class, 'slider_id');
    }

    /**
     * Check if this page is a protected system page that cannot be deleted.
     */
    public function isSystemPage(): bool
    {
        return !empty($this->system_key);
    }

    /**
     * Determine if page can be safely deleted.
     */
    public function canBeDeleted(): bool
    {
        return empty($this->system_key);
    }

    /**
     * Localized title accessor.
     */
    public function getTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? $this->title_ar : $this->title_en;
    }

    /**
     * Localized slug accessor.
     */
    public function getSlugAttribute(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? $this->slug_ar : $this->slug_en;
    }

    /**
     * Localized content accessor.
     */
    public function getContentAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->content_ar ?: $this->content_en) : ($this->content_en ?: $this->content_ar);
    }

    /**
     * Localized SEO title accessor.
     */
    public function getMetaTitleAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->meta_title_ar ?: $this->title_ar) : ($this->meta_title_en ?: $this->title_en);
    }

    /**
     * Localized SEO description accessor.
     */
    public function getMetaDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->meta_description_ar ?: $this->meta_description_en) : ($this->meta_description_en ?: $this->meta_description_ar);
    }

    /**
     * Scope for published pages.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Scope for pages to show in navigation.
     */
    public function scopeInNav(Builder $query): Builder
    {
        return $query->where('show_in_nav', true);
    }

    /**
     * Scope for ordered pages.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Scope search by either Arabic or English slug.
     */
    public function scopeBySlug(Builder $query, string $slug): Builder
    {
        return $query->where(function ($q) use ($slug) {
            $q->where('slug_ar', $slug)->orWhere('slug_en', $slug);
        });
    }
}
