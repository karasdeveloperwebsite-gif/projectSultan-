<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Services\VideoService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerReview extends Model
{
    use HasFactory, HasMedia;

    public const TYPE_VIDEO = 'video';
    public const TYPE_SCREENSHOT = 'screenshot';

    public const PLATFORMS = [
        'tiktok' => 'TikTok',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'youtube' => 'YouTube',
        'whatsapp' => 'WhatsApp',
        'x' => 'X (Twitter)',
        'other' => 'Other',
    ];

    protected $fillable = [
        'customer_name',
        'description_ar',
        'description_en',
        'media_type',
        'social_platform',
        'source_url',
        'video_url',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function mediaTypes(): array
    {
        return [
            self::TYPE_SCREENSHOT => __('admin.review_type_screenshot'),
            self::TYPE_VIDEO => __('admin.review_type_video'),
        ];
    }

    public static function platforms(): array
    {
        return [
            'tiktok' => 'TikTok',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'youtube' => 'YouTube',
            'whatsapp' => 'WhatsApp',
            'x' => 'X',
            'other' => __('admin.platform_other'),
        ];
    }

    public function getDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar'
            ? ($this->description_ar ?: $this->description_en)
            : ($this->description_en ?: $this->description_ar);
    }

    public function getPlatformLabelAttribute(): ?string
    {
        if (empty($this->social_platform)) {
            return null;
        }

        return self::platforms()[$this->social_platform] ?? ucfirst($this->social_platform);
    }

    public function isVideo(): bool
    {
        return $this->media_type === self::TYPE_VIDEO;
    }

    public function isScreenshot(): bool
    {
        return $this->media_type === self::TYPE_SCREENSHOT;
    }

    /**
     * Resolve the playable video URL (uploaded local video or external video_url).
     */
    public function getResolvedVideoUrlAttribute(): ?string
    {
        if (! $this->isVideo()) {
            return null;
        }

        $videoService = app(VideoService::class);

        $videoMedia = $this->media->first(function (Media $media) use ($videoService) {
            return ! $media->is_primary && (
                ($media->path && str_contains($media->path, 'customer-reviews/videos'))
                || $videoService->isVideo($media->url)
            );
        });

        if ($videoMedia?->url) {
            return $videoMedia->url;
        }

        return $this->video_url ?: null;
    }

    /**
     * Resolve the poster/thumbnail image URL for a video review (never returns a video URL).
     */
    public function getPosterUrlAttribute(): ?string
    {
        $videoService = app(VideoService::class);

        $posterMedia = $this->media->first(function (Media $media) use ($videoService) {
            return $media->is_primary && $media->url && ! $videoService->isVideo($media->url);
        });

        if ($posterMedia?->url) {
            return $posterMedia->url;
        }

        if ($this->isVideo() && $this->resolved_video_url) {
            return $videoService->getThumbnailUrl($this->resolved_video_url);
        }

        return null;
    }

    /**
     * Resolve the screenshot image URL for a screenshot review.
     */
    public function getScreenshotUrlAttribute(): ?string
    {
        if ($this->isVideo()) {
            return null;
        }

        $videoService = app(VideoService::class);

        $imageMedia = $this->media->first(function (Media $media) use ($videoService) {
            return $media->is_primary && $media->url && ! $videoService->isVideo($media->url);
        }) ?: $this->media->first(fn (Media $media) => $media->url && ! $videoService->isVideo($media->url));

        return $imageMedia?->url ?: null;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeHomepageOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id');
    }
}
