<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaThumbnailTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_external_url_resolves_correctly(): void
    {
        $category = Category::factory()->create();
        $media = $category->media()->create([
            'source' => 'external',
            'external_url' => 'https://images.unsplash.com/photo-1617038220319',
            'is_primary' => true,
        ]);

        $this->assertEquals('https://images.unsplash.com/photo-1617038220319', $media->url);
        $this->assertEquals('https://images.unsplash.com/photo-1617038220319', $category->imageUrl);
    }

    public function test_media_local_path_resolves_using_request_host_and_port(): void
    {
        Storage::fake('public');
        $product = Product::factory()->create();
        $file = UploadedFile::fake()->image('fabric.jpg');

        $media = app(\App\Services\MediaService::class)->attachLocal($product, $file, isPrimary: true);

        $url = $media->url;
        $this->assertStringContainsString('/storage/' . $media->path, $url);
        $this->assertEquals('/storage/' . $media->path, parse_url($url, PHP_URL_PATH));
    }

    public function test_missing_media_falls_back_to_placeholder(): void
    {
        $product = Product::factory()->create();
        $this->assertNull($product->primaryImage);
        $this->assertStringContainsString('images/placeholder-fabric.webp', $product->imageUrl);
    }
}
