<?php

namespace App\Services;

class VideoService
{
    public const TYPE_DIRECT = 'direct';
    public const TYPE_YOUTUBE = 'youtube';
    public const TYPE_VIMEO = 'vimeo';

    /**
     * Determine if a given URL or file path represents a video.
     */
    public function isVideo(?string $url): bool
    {
        if (empty($url)) {
            return false;
        }

        return $this->detectType($url) !== null;
    }

    /**
     * Detect the video type (direct, youtube, vimeo, or null if not a video).
     */
    public function detectType(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);

        if ($this->extractYouTubeId($url) !== null) {
            return self::TYPE_YOUTUBE;
        }

        if ($this->extractVimeoId($url) !== null) {
            return self::TYPE_VIMEO;
        }

        if ($this->isDirectVideo($url)) {
            return self::TYPE_DIRECT;
        }

        return null;
    }

    /**
     * Check if a URL or path is a direct video file.
     */
    public function isDirectVideo(?string $url): bool
    {
        if (empty($url)) {
            return false;
        }

        $url = trim($url);

        // Check file extension in URL path
        $path = parse_url($url, PHP_URL_PATH) ?? $url;
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $videoExtensions = ['mp4', 'webm', 'ogg', 'ogv', 'mov', 'm4v', '3gp', 'avi'];
        if (in_array($extension, $videoExtensions, true)) {
            return true;
        }

        // Cloudinary video URL pattern: e.g. /video/upload/...
        if (str_contains($url, '/video/upload/')) {
            return true;
        }

        return false;
    }

    /**
     * Extract YouTube ID from various YouTube URL formats.
     */
    public function extractYouTubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);

        // Matches:
        // - https://www.youtube.com/watch?v=VIDEO_ID
        // - https://youtube.com/watch?v=VIDEO_ID&t=10s
        // - https://youtu.be/VIDEO_ID
        // - https://www.youtube.com/shorts/VIDEO_ID
        // - https://www.youtube.com/embed/VIDEO_ID
        // - https://www.youtube.com/v/VIDEO_ID
        // - https://m.youtube.com/watch?v=VIDEO_ID
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts|live)\/|.*[?&]v=)|youtu\.be\/)([\w-]{11})/i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Extract Vimeo ID from various Vimeo URL formats.
     */
    public function extractVimeoId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);

        // Matches:
        // - https://vimeo.com/123456789
        // - https://player.vimeo.com/video/123456789
        // - https://vimeo.com/channels/staffpicks/123456789
        // - https://vimeo.com/groups/name/videos/123456789
        if (preg_match('/(?:vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/[^\/]*\/videos\/|video\/|album\/(?:\d+\/)?video\/|)|player\.vimeo\.com\/video\/)(\d+)/i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Generate an embed URL for iframes.
     */
    public function getEmbedUrl(?string $url, bool $autoplay = true): ?string
    {
        $type = $this->detectType($url);

        if ($type === self::TYPE_YOUTUBE) {
            $id = $this->extractYouTubeId($url);
            $auto = $autoplay ? '1' : '0';
            return "https://www.youtube-nocookie.com/embed/{$id}?autoplay={$auto}&rel=0&playsinline=1";
        }

        if ($type === self::TYPE_VIMEO) {
            $id = $this->extractVimeoId($url);
            $auto = $autoplay ? '1' : '0';
            return "https://player.vimeo.com/video/{$id}?autoplay={$auto}&dnt=1&playsinline=1";
        }

        return null;
    }

    /**
     * Generate thumbnail URL for the video source if available.
     */
    public function getThumbnailUrl(?string $url): ?string
    {
        $type = $this->detectType($url);

        if ($type === self::TYPE_YOUTUBE) {
            $id = $this->extractYouTubeId($url);
            return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
        }

        if ($type === self::TYPE_VIMEO) {
            $id = $this->extractVimeoId($url);
            return "https://vumbnail.com/{$id}.jpg";
        }

        return null;
    }

    /**
     * Get MIME type for direct videos.
     */
    public function getMimeType(?string $url): string
    {
        if (empty($url)) {
            return 'video/mp4';
        }

        $path = parse_url($url, PHP_URL_PATH) ?? $url;
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'webm' => 'video/webm',
            'ogg', 'ogv' => 'video/ogg',
            'mov' => 'video/quicktime',
            default => 'video/mp4',
        };
    }
}
