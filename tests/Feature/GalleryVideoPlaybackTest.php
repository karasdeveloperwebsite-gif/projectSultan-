<?php

namespace Tests\Feature;

use App\Livewire\Admin\Gallery\GalleryCreate;
use App\Livewire\Admin\Gallery\GalleryEdit;
use App\Livewire\Admin\Gallery\GalleryIndex;
use App\Models\GalleryItem;
use App\Models\Media;
use App\Models\User;
use App\Services\MediaService;
use App\Services\VideoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GalleryVideoPlaybackTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_youtube_url_generates_valid_embed_and_thumbnail(): void
    {
        $item = GalleryItem::factory()->create([
            'title_en' => 'YouTube Craft Weave',
            'title_ar' => 'فيديو حياكة النسيج',
        ]);

        $item->media()->create([
            'source' => 'external',
            'external_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_primary' => true,
        ]);

        $item = $item->fresh('primaryImage');

        $this->assertTrue($item->is_video);
        $this->assertSame(VideoService::TYPE_YOUTUBE, $item->video_type);
        $this->assertStringContainsString('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $item->video_embed_url);
        $this->assertStringContainsString('https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $item->thumbnail_url);
    }

    public function test_vimeo_url_generates_valid_embed_and_thumbnail(): void
    {
        $item = GalleryItem::factory()->create([
            'title_en' => 'Vimeo Atelier Tour',
            'title_ar' => 'جولة في المشغل عبر فيميو',
        ]);

        $item->media()->create([
            'source' => 'external',
            'external_url' => 'https://vimeo.com/76979871',
            'is_primary' => true,
        ]);

        $item = $item->fresh('primaryImage');

        $this->assertTrue($item->is_video);
        $this->assertSame(VideoService::TYPE_VIMEO, $item->video_type);
        $this->assertStringContainsString('https://player.vimeo.com/video/76979871', $item->video_embed_url);
        $this->assertStringContainsString('https://vumbnail.com/76979871.jpg', $item->thumbnail_url);
    }

    public function test_direct_cloudinary_mp4_video_handling(): void
    {
        $cloudinaryUrl = 'https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/WhatsApp_Video_2026-11-30_at_4.02.44_PM.mp4';

        $item = GalleryItem::factory()->create([
            'title_en' => 'Cloudinary Tailoring Clip',
            'title_ar' => 'مقطع تفصيل سحابي',
        ]);

        $item->media()->create([
            'source' => 'external',
            'external_url' => $cloudinaryUrl,
            'is_primary' => true,
        ]);

        $item = $item->fresh('primaryImage');

        $this->assertTrue($item->is_video);
        $this->assertSame(VideoService::TYPE_DIRECT, $item->video_type);
        $this->assertSame('video/mp4', $item->video_mime_type);
        $this->assertSame($cloudinaryUrl, $item->video_url);
    }

    public function test_local_uploaded_video_handling(): void
    {
        Storage::fake('public');

        $item = GalleryItem::factory()->create([
            'title_en' => 'Local Showroom Video',
            'title_ar' => 'فيديو محلي للمعرض',
        ]);

        $file = UploadedFile::fake()->create('showroom_tour.mp4', 15000, 'video/mp4');
        $media = app(MediaService::class)->attachLocal($item, $file, isPrimary: true, directory: 'gallery');

        $item = $item->fresh('primaryImage');

        $this->assertTrue($item->is_video);
        $this->assertSame(VideoService::TYPE_DIRECT, $item->video_type);
        $this->assertSame('video/mp4', $item->video_mime_type);
        $this->assertStringContainsString('storage/gallery/', $item->video_url);
    }

    public function test_missing_thumbnail_does_not_prevent_video_playback(): void
    {
        $item = GalleryItem::factory()->create([
            'title_en' => 'No Poster Video',
        ]);

        $item->media()->create([
            'source' => 'external',
            'external_url' => 'https://example.com/craft.mp4',
            'is_primary' => true,
        ]);

        $item = $item->fresh('primaryImage');

        $this->assertTrue($item->is_video);
        $this->assertNull($item->thumbnail_url);
        $this->assertSame('https://example.com/craft.mp4', $item->video_url);
    }

    public function test_gallery_page_renders_video_experience_in_both_locales(): void
    {
        $videoItem = GalleryItem::factory()->create([
            'title_ar' => 'فيديو الجودة الفاخرة',
            'title_en' => 'Royal Fabric Video',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $videoItem->media()->create([
            'source' => 'external',
            'external_url' => 'https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/fabric.mp4',
            'is_primary' => true,
        ]);

        // Arabic RTL test
        $arResponse = $this->get('/ar/gallery');
        $arResponse->assertStatus(200);
        $arResponse->assertSee('فيديو الجودة الفاخرة');
        $arResponse->assertSee('open-media-modal');
        // Ensure video url is not rendered in an img tag
        $arResponse->assertDontSee('<img src="https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/fabric.mp4"', false);

        // English LTR test
        $enResponse = $this->get('/en/gallery');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('Royal Fabric Video');
        $enResponse->assertSee('open-media-modal');
        $enResponse->assertDontSee('<img src="https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/fabric.mp4"', false);
    }

    public function test_homepage_gallery_section_supports_videos_correctly(): void
    {
        $videoItem = GalleryItem::factory()->create([
            'title_ar' => 'فيديو المعرض الرئيسي',
            'title_en' => 'Main Showroom Video',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $videoItem->media()->create([
            'source' => 'external',
            'external_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_primary' => true,
        ]);

        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertSee('img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', false);
        $response->assertSee('open-media-modal', false);
        // Ensure YouTube link is never placed directly as an image source
        $response->assertDontSee('<img src="https://www.youtube.com/watch?v=dQw4w9WgXcQ"', false);
    }

    public function test_admin_can_add_external_video_url_to_gallery(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(GalleryCreate::class)
            ->set('form.title_en', 'Admin Video Test')
            ->set('form.title_ar', 'تجربة فيديو من لوحة التحكم')
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/test.mp4')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $item = GalleryItem::where('title_en', 'Admin Video Test')->firstOrFail();
        $this->assertTrue($item->is_video);
        $this->assertSame(VideoService::TYPE_DIRECT, $item->video_type);
        $this->assertSame('https://res.cloudinary.com/uyy2g9kj/video/upload/v1796066117/test.mp4', $item->video_url);
    }
}
