<?php

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasMedia
{
    /**
     * Boot the trait to clean up media on parent deletion.
     */
    protected static function bootHasMedia(): void
    {
        static::deleting(function ($model) {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            // Delete each Media model instance to trigger its deleted lifecycle hook
            // and safely clean up associated physical files from Storage after commit.
            $model->media()->cursor()->each(function (Media $media) {
                $media->delete();
            });
        });
    }

    /**
     * All media records associated with the model.
     */
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * The primary image for this model.
     */
    public function primaryImage(): MorphOne
    {
        return $this->morphOne(Media::class, 'mediable')->where('is_primary', true);
    }

    /**
     * Convenient accessor for primary image URL with fallback.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->primaryImage?->url ?? $this->media->first()?->url ?? asset('images/placeholder-fabric.webp');
    }

    /**
     * Check if primary media is a video.
     */
    public function getIsVideoAttribute(): bool
    {
        $primary = $this->primaryImage ?? $this->media->first();
        return $primary?->is_video ?? false;
    }

    /**
     * Get the video type ('direct', 'youtube', 'vimeo', or null).
     */
    public function getVideoTypeAttribute(): ?string
    {
        $primary = $this->primaryImage ?? $this->media->first();
        return $primary?->video_type;
    }

    /**
     * Get the video URL if this item is a video.
     */
    public function getVideoUrlAttribute(): ?string
    {
        $primary = $this->primaryImage ?? $this->media->first();
        return $primary?->is_video ? $primary->url : null;
    }

    /**
     * Get the video embed URL for iframes.
     */
    public function getVideoEmbedUrlAttribute(): ?string
    {
        $primary = $this->primaryImage ?? $this->media->first();
        return $primary?->video_embed_url;
    }

    /**
     * Get the video MIME type for HTML5 video player.
     */
    public function getVideoMimeTypeAttribute(): string
    {
        $primary = $this->primaryImage ?? $this->media->first();
        return $primary?->video_mime_type ?? 'video/mp4';
    }

    /**
     * Visual thumbnail URL (or null for direct videos without poster).
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        $primary = $this->primaryImage ?? $this->media->first();
        if (! $primary) {
            return asset('images/placeholder-fabric.webp');
        }

        return $primary->thumbnail_url;
    }

    /**
     * Explicitly delete all media attached to this model.
     */
    public function clearMedia(): void
    {
        $this->media()->cursor()->each(function (Media $media) {
            $media->delete();
        });
    }
}
