<?php

namespace Tests\Unit;

use App\Services\VideoService;
use PHPUnit\Framework\TestCase;

class VideoServiceTest extends TestCase
{
    protected VideoService $videoService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->videoService = new VideoService();
    }

    public function test_detects_youtube_urls(): void
    {
        $urls = [
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ' => 'dQw4w9WgXcQ',
            'https://youtube.com/watch?v=dQw4w9WgXcQ&t=42s' => 'dQw4w9WgXcQ',
            'https://youtu.be/dQw4w9WgXcQ' => 'dQw4w9WgXcQ',
            'https://www.youtube.com/shorts/dQw4w9WgXcQ' => 'dQw4w9WgXcQ',
            'https://www.youtube.com/embed/dQw4w9WgXcQ' => 'dQw4w9WgXcQ',
            'https://m.youtube.com/watch?v=dQw4w9WgXcQ' => 'dQw4w9WgXcQ',
        ];

        foreach ($urls as $url => $expectedId) {
            $this->assertTrue($this->videoService->isVideo($url), "Failed asserting that {$url} is a video");
            $this->assertSame(VideoService::TYPE_YOUTUBE, $this->videoService->detectType($url));
            $this->assertSame($expectedId, $this->videoService->extractYouTubeId($url));
            $this->assertStringContainsString($expectedId, $this->videoService->getEmbedUrl($url));
            $this->assertStringContainsString($expectedId, $this->videoService->getThumbnailUrl($url));
        }
    }

    public function test_detects_vimeo_urls(): void
    {
        $urls = [
            'https://vimeo.com/76979871' => '76979871',
            'https://player.vimeo.com/video/76979871' => '76979871',
            'https://vimeo.com/channels/staffpicks/76979871' => '76979871',
        ];

        foreach ($urls as $url => $expectedId) {
            $this->assertTrue($this->videoService->isVideo($url), "Failed asserting that {$url} is a video");
            $this->assertSame(VideoService::TYPE_VIMEO, $this->videoService->detectType($url));
            $this->assertSame($expectedId, $this->videoService->extractVimeoId($url));
            $this->assertStringContainsString("player.vimeo.com/video/{$expectedId}", $this->videoService->getEmbedUrl($url));
            $this->assertStringContainsString("vumbnail.com/{$expectedId}.jpg", $this->videoService->getThumbnailUrl($url));
        }
    }

    public function test_detects_direct_video_urls(): void
    {
        $urls = [
            'https://example.com/videos/fabric-craft.mp4' => 'video/mp4',
            'https://example.com/media/clip.webm' => 'video/webm',
            'https://example.com/media/clip.ogg' => 'video/ogg',
            'https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/WhatsApp_Video_2026-11-30_at_4.02.44_PM.mp4' => 'video/mp4',
        ];

        foreach ($urls as $url => $expectedMime) {
            $this->assertTrue($this->videoService->isVideo($url), "Failed asserting that {$url} is a video");
            $this->assertSame(VideoService::TYPE_DIRECT, $this->videoService->detectType($url));
            $this->assertSame($expectedMime, $this->videoService->getMimeType($url));
            $this->assertNull($this->videoService->getEmbedUrl($url));
            $this->assertNull($this->videoService->getThumbnailUrl($url));
        }
    }

    public function test_returns_false_for_images_and_invalid_urls(): void
    {
        $nonVideos = [
            'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=800',
            'https://example.com/photo.jpg',
            'https://example.com/photo.png',
            'https://example.com/document.pdf',
            '',
            null,
        ];

        foreach ($nonVideos as $url) {
            $this->assertFalse($this->videoService->isVideo($url));
            $this->assertNull($this->videoService->detectType($url));
        }
    }
}
