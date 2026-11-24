<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\GalleryItem;
use App\Models\Media;
use App\Models\Product;
use App\Models\Slider;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /**
     * Test deleting a single local media item deletes the physical file.
     */
    public function test_delete_single_media_item(): void
    {
        $category = Category::create([
            'name_ar' => 'أقمشة فاخرة',
            'name_en' => 'Luxury Fabrics',
            'slug_ar' => 'luxury-fabrics-ar',
            'slug_en' => 'luxury-fabrics',
        ]);

        $file = UploadedFile::fake()->image('single-image.jpg');
        $mediaService = app(MediaService::class);
        $media = $mediaService->attachLocal($category, $file, isPrimary: true, directory: 'categories');

        Storage::disk('public')->assertExists($media->path);
        $this->assertDatabaseHas('media', ['id' => $media->id]);

        // Delete using deleteMedia
        $mediaService->deleteMedia($media);

        Storage::disk('public')->assertMissing($media->path);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    /**
     * Test direct model delete() on Media also cleans up the storage file.
     */
    public function test_direct_media_model_delete_removes_physical_file(): void
    {
        $category = Category::create([
            'name_ar' => 'أقمشة صيفية',
            'name_en' => 'Summer Fabrics',
            'slug_ar' => 'summer-fabrics-ar',
            'slug_en' => 'summer-fabrics',
        ]);

        $file = UploadedFile::fake()->image('direct-delete.jpg');
        $mediaService = app(MediaService::class);
        $media = $mediaService->attachLocal($category, $file, isPrimary: true, directory: 'categories');

        Storage::disk('public')->assertExists($media->path);

        $media->delete();

        Storage::disk('public')->assertMissing($media->path);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    /**
     * Test deleting a product deletes all its media (primary + additional images).
     */
    public function test_delete_product_removes_all_its_images(): void
    {
        $category = Category::create([
            'name_ar' => 'حرير',
            'name_en' => 'Silk',
            'slug_ar' => 'silk-ar',
            'slug_en' => 'silk',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name_ar' => 'ثوب حرير أصلي',
            'name_en' => 'Original Silk Thobe',
            'slug_ar' => 'silk-thobe-ar',
            'slug_en' => 'silk-thobe',
            'price' => 750.00,
            'status' => 'published',
        ]);

        $mediaService = app(MediaService::class);

        $primaryFile = UploadedFile::fake()->image('primary.jpg');
        $primaryMedia = $mediaService->attachLocal($product, $primaryFile, isPrimary: true, directory: 'products');

        $secondaryFile1 = UploadedFile::fake()->image('gallery1.jpg');
        $secondaryMedia1 = $mediaService->attachLocal($product, $secondaryFile1, isPrimary: false, directory: 'products');

        $secondaryFile2 = UploadedFile::fake()->image('gallery2.jpg');
        $secondaryMedia2 = $mediaService->attachLocal($product, $secondaryFile2, isPrimary: false, directory: 'products');

        Storage::disk('public')->assertExists($primaryMedia->path);
        Storage::disk('public')->assertExists($secondaryMedia1->path);
        Storage::disk('public')->assertExists($secondaryMedia2->path);
        $this->assertEquals(3, $product->media()->count());

        // Delete product
        $product->delete();

        // Database records deleted
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('media', ['id' => $primaryMedia->id]);
        $this->assertDatabaseMissing('media', ['id' => $secondaryMedia1->id]);
        $this->assertDatabaseMissing('media', ['id' => $secondaryMedia2->id]);

        // Storage files deleted
        Storage::disk('public')->assertMissing($primaryMedia->path);
        Storage::disk('public')->assertMissing($secondaryMedia1->path);
        Storage::disk('public')->assertMissing($secondaryMedia2->path);
    }

    /**
     * Test deleting a category deletes all its associated media files.
     */
    public function test_delete_category_removes_its_images(): void
    {
        $category = Category::create([
            'name_ar' => 'كتان إيطالي',
            'name_en' => 'Italian Linen',
            'slug_ar' => 'italian-linen-ar',
            'slug_en' => 'italian-linen',
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('cat-cover.jpg');
        $media = $mediaService->attachLocal($category, $file, isPrimary: true, directory: 'categories');

        Storage::disk('public')->assertExists($media->path);

        $category->delete();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    /**
     * Test deleting a slider removes its image file.
     */
    public function test_delete_slider_removes_its_image(): void
    {
        $slider = Slider::create([
            'title_ar' => 'عرض الموسم',
            'title_en' => 'Season Offer',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('slider-banner.jpg');
        $media = $mediaService->attachLocal($slider, $file, isPrimary: true, directory: 'sliders');

        Storage::disk('public')->assertExists($media->path);

        $slider->delete();

        $this->assertDatabaseMissing('sliders', ['id' => $slider->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    /**
     * Test deleting a gallery item removes its image file.
     */
    public function test_delete_gallery_item_removes_its_image(): void
    {
        $item = GalleryItem::create([
            'title_ar' => 'صورة من المعرض',
            'title_en' => 'Gallery Photo',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('gallery-sample.jpg');
        $media = $mediaService->attachLocal($item, $file, isPrimary: true, directory: 'gallery');

        Storage::disk('public')->assertExists($media->path);

        $item->delete();

        $this->assertDatabaseMissing('gallery_items', ['id' => $item->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    /**
     * Test deleting a collection removes its image file.
     */
    public function test_delete_collection_removes_its_image(): void
    {
        $collection = Collection::create([
            'name_ar' => 'المجموعة الملكية',
            'name_en' => 'Royal Collection',
            'slug_ar' => 'royal-collection-ar',
            'slug_en' => 'royal-collection',
            'status' => 'published',
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('collection-cover.jpg');
        $media = $mediaService->attachLocal($collection, $file, isPrimary: true, directory: 'collections');

        Storage::disk('public')->assertExists($media->path);

        $collection->delete();

        $this->assertDatabaseMissing('collections', ['id' => $collection->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    /**
     * Test deleting an external URL media does not attempt storage operations or throw errors.
     */
    public function test_delete_external_media_does_not_affect_storage(): void
    {
        $category = Category::create([
            'name_ar' => 'تصنيف خارجي',
            'name_en' => 'External Cat',
            'slug_ar' => 'external-cat-ar',
            'slug_en' => 'external-cat',
        ]);

        $mediaService = app(MediaService::class);
        $media = $mediaService->attachExternal(
            $category,
            'https://cdn.example.com/fabrics/silk.webp',
            isPrimary: true
        );

        $this->assertEquals('external', $media->source);
        $this->assertEquals('https://cdn.example.com/fabrics/silk.webp', $media->external_url);

        // Deleting the external media should succeed cleanly without storage interactions
        $media->delete();

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    /**
     * Test that deleting a media item or parent does NOT delete unrelated files in Storage.
     */
    public function test_deletion_does_not_affect_unrelated_files(): void
    {
        // Put unrelated files in storage
        Storage::disk('public')->put('products/keep_this_unrelated_product.jpg', 'fake-bytes-1');
        Storage::disk('public')->put('categories/keep_this_category.jpg', 'fake-bytes-2');

        $category = Category::create([
            'name_ar' => 'تصنيف للحذف',
            'name_en' => 'Cat to delete',
            'slug_ar' => 'cat-to-delete-ar',
            'slug_en' => 'cat-to-delete',
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('targeted_for_deletion.jpg');
        $media = $mediaService->attachLocal($category, $file, isPrimary: true, directory: 'categories');

        Storage::disk('public')->assertExists($media->path);
        Storage::disk('public')->assertExists('products/keep_this_unrelated_product.jpg');
        Storage::disk('public')->assertExists('categories/keep_this_category.jpg');

        // Delete category
        $category->delete();

        // Targeted media is deleted
        Storage::disk('public')->assertMissing($media->path);

        // Unrelated files MUST remain untouched
        Storage::disk('public')->assertExists('products/keep_this_unrelated_product.jpg');
        Storage::disk('public')->assertExists('categories/keep_this_category.jpg');
    }

    /**
     * Test transaction rollback preserves files on disk.
     */
    public function test_transaction_rollback_prevents_file_deletion(): void
    {
        $category = Category::create([
            'name_ar' => 'تصنيف تجريبي ترانزاكشن',
            'name_en' => 'Tx Cat',
            'slug_ar' => 'tx-cat-ar',
            'slug_en' => 'tx-cat',
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('tx-file.jpg');
        $media = $mediaService->attachLocal($category, $file, isPrimary: true, directory: 'categories');

        Storage::disk('public')->assertExists($media->path);

        try {
            DB::transaction(function () use ($category) {
                $category->delete();
                throw new \Exception('Simulated database failure leading to rollback.');
            });
        } catch (\Throwable $e) {
            // Expected exception
        }

        // Because transaction was rolled back, the category and media still exist in DB
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('media', ['id' => $media->id]);

        // Physical file in storage MUST NOT have been deleted
        Storage::disk('public')->assertExists($media->path);
    }

    /**
     * Test transaction commit deletes files on disk.
     */
    public function test_transaction_commit_executes_file_deletion(): void
    {
        $category = Category::create([
            'name_ar' => 'تصنيف كوميت',
            'name_en' => 'Commit Cat',
            'slug_ar' => 'commit-cat-ar',
            'slug_en' => 'commit-cat',
        ]);

        $mediaService = app(MediaService::class);
        $file = UploadedFile::fake()->image('commit-file.jpg');
        $media = $mediaService->attachLocal($category, $file, isPrimary: true, directory: 'categories');

        Storage::disk('public')->assertExists($media->path);

        DB::transaction(function () use ($category) {
            $category->delete();
        });

        // Records deleted
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);

        // Physical file MUST be deleted after commit
        Storage::disk('public')->assertMissing($media->path);
    }

    /**
     * Test shared file safety: if two Media records point to the same physical path,
     * deleting the first record does not delete the physical file.
     * Deleting the second record deletes the file.
     */
    public function test_shared_file_is_not_deleted_until_last_reference_is_removed(): void
    {
        $cat1 = Category::create([
            'name_ar' => 'تصنيف أول',
            'name_en' => 'Cat 1',
            'slug_ar' => 'cat-1-ar',
            'slug_en' => 'cat-1',
        ]);

        $cat2 = Category::create([
            'name_ar' => 'تصنيف ثان',
            'name_en' => 'Cat 2',
            'slug_ar' => 'cat-2-ar',
            'slug_en' => 'cat-2',
        ]);

        $sharedPath = 'shared/pattern.webp';
        Storage::disk('public')->put($sharedPath, 'shared-content');

        $media1 = $cat1->media()->create([
            'source' => 'local',
            'disk' => 'public',
            'path' => $sharedPath,
            'is_primary' => true,
        ]);

        $media2 = $cat2->media()->create([
            'source' => 'local',
            'disk' => 'public',
            'path' => $sharedPath,
            'is_primary' => true,
        ]);

        Storage::disk('public')->assertExists($sharedPath);

        // Delete first category
        $cat1->delete();

        $this->assertDatabaseMissing('media', ['id' => $media1->id]);
        $this->assertDatabaseHas('media', ['id' => $media2->id]);

        // The shared file MUST still exist because media2 still references it
        Storage::disk('public')->assertExists($sharedPath);

        // Now delete second category
        $cat2->delete();

        $this->assertDatabaseMissing('media', ['id' => $media2->id]);

        // Now the shared file should be removed because no active references remain
        Storage::disk('public')->assertMissing($sharedPath);
    }
}
