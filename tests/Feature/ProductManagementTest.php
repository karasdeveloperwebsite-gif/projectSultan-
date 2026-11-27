<?php

namespace Tests\Feature;

use App\Livewire\Admin\Products\ProductCreate;
use App\Livewire\Admin\Products\ProductEdit;
use App\Livewire\Admin\Products\ProductIndex;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
        $this->category = Category::factory()->create([
            'name_en' => 'Luxury Silks',
            'name_ar' => 'حرير فاخر',
        ]);
    }

    /**
     * Test full product CRUD operations via Livewire.
     */
    public function test_product_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $col1 = Collection::factory()->create(['name_en' => 'Spring 2026']);
        $col2 = Collection::factory()->create(['name_en' => 'VIP Club']);

        // 1. Create Product
        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_en', 'Imperial Velvet')
            ->set('form.name_ar', 'مخمل إمبراطوري')
            ->set('form.slug_en', 'imperial-velvet')
            ->set('form.slug_ar', 'imperial-velvet-ar')
            ->set('form.sku', 'VEL-IMP-001')
            ->set('form.price', 1250.50)
            ->set('form.status', 'published')
            ->set('form.is_featured', true)
            ->set('form.sort_order', 1)
            ->set('form.collection_ids', [$col1->id, $col2->id])
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/velvet.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));

        $product = Product::where('sku', 'VEL-IMP-001')->first();
        $this->assertNotNull($product);
        $this->assertEquals('مخمل إمبراطوري', $product->name_ar);
        $this->assertEquals('1250.50', $product->price);
        $this->assertTrue($product->is_featured);
        $this->assertEquals('published', $product->status);
        $this->assertEquals($this->category->id, $product->category_id);
        $this->assertCount(2, $product->collections);
        $this->assertNotNull($product->primaryImage);

        // 2. Update Product via dedicated Edit page
        Livewire::test(ProductEdit::class, ['product' => $product])
            ->set('form.name_en', 'Royal Imperial Velvet')
            ->set('form.price', 1450.00)
            ->set('form.collection_ids', [$col1->id]) // remove col2
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));

        $freshProduct = $product->fresh();
        $this->assertEquals('Royal Imperial Velvet', $freshProduct->name_en);
        $this->assertEquals('1450.00', $freshProduct->price);
        $this->assertCount(1, $freshProduct->collections);
        $this->assertTrue($freshProduct->collections->contains($col1));
        $this->assertFalse($freshProduct->collections->contains($col2));

        // 3. Delete Product on Index
        Livewire::test(ProductIndex::class)
            ->call('deleteProduct', $product->id);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    /**
     * Test price validation (rejecting negative numbers).
     */
    public function test_price_validation(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_en', 'Test Fabric')
            ->set('form.name_ar', 'قماش تجريبي')
            ->set('form.price', -50.00)
            ->call('save')
            ->assertHasErrors(['form.price']);
    }

    /**
     * Test Arabic and English slug generation and uniqueness on update.
     */
    public function test_slug_generation_and_uniqueness_on_update(): void
    {
        $this->actingAs($this->admin);

        $existing = Product::factory()->create([
            'category_id' => $this->category->id,
            'name_en' => 'Damascus Brocade',
            'name_ar' => 'بروكار دمشقي',
            'slug_en' => 'damascus-brocade',
            'slug_ar' => 'damascus-brocade-ar',
            'sku' => 'BRO-DAM-01',
        ]);

        // Attempt to create second product with duplicate slug
        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_en', 'Another Fabric')
            ->set('form.name_ar', 'قماش آخر')
            ->set('form.slug_en', 'damascus-brocade')
            ->set('form.slug_ar', 'damascus-brocade-ar')
            ->call('save')
            ->assertHasErrors(['form.slug_en', 'form.slug_ar']);

        // Updating the existing product with the same slug must succeed
        Livewire::test(ProductEdit::class, ['product' => $existing])
            ->set('form.short_description_en', 'Updated description.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));
    }

    /**
     * Test featured and published query scopes.
     */
    public function test_featured_and_published_scopes(): void
    {
        Product::factory()->create([
            'category_id' => $this->category->id,
            'name_en' => 'Featured Silk',
            'is_featured' => true,
            'status' => 'published',
        ]);

        Product::factory()->create([
            'category_id' => $this->category->id,
            'name_en' => 'Normal Silk',
            'is_featured' => false,
            'status' => 'published',
        ]);

        Product::factory()->create([
            'category_id' => $this->category->id,
            'name_en' => 'Draft Silk',
            'is_featured' => true,
            'status' => 'draft',
        ]);

        $featured = Product::query()->featured()->get();
        $this->assertCount(2, $featured);

        $published = Product::query()->published()->get();
        $this->assertCount(2, $published);

        $featuredPublished = Product::query()->published()->featured()->get();
        $this->assertCount(1, $featuredPublished);
        $this->assertEquals('Featured Silk', $featuredPublished->first()->name_en);
    }

    /**
     * Test product media relationships (primary image and additional images).
     */
    public function test_product_media_relationships(): void
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name_en' => 'Egyptian Cotton',
        ]);

        $mediaService = app(MediaService::class);

        $file1 = UploadedFile::fake()->image('main.jpg');
        $primary = $mediaService->attachLocal($product, $file1, isPrimary: true, directory: 'products');

        $file2 = UploadedFile::fake()->image('texture.jpg');
        $secondary = $mediaService->attachLocal($product, $file2, isPrimary: false, directory: 'products');

        $this->assertEquals(2, $product->media()->count());
        $this->assertEquals($primary->id, $product->primaryImage->id);
        $this->assertEquals($primary->url, $product->image_url);

        // Resetting primary works cleanly
        $mediaService->attachExternal($product, 'https://example.com/new-main.jpg', isPrimary: true);
        $product->refresh();
        $this->assertEquals('https://example.com/new-main.jpg', $product->primaryImage->external_url);
        $this->assertCount(3, $product->media()->get());
    }

    /**
     * Test uploading multiple images at once and managing them in ProductEdit.
     */
    public function test_uploading_multiple_images_and_managing_gallery(): void
    {
        $this->actingAs($this->admin);

        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name_ar' => 'صوف كشمير ملكي',
            'name_en' => 'Royal Cashmere Wool',
        ]);

        $file1 = UploadedFile::fake()->image('img1.webp', 800, 800);
        $file2 = UploadedFile::fake()->image('img2.webp', 800, 800);
        $file3 = UploadedFile::fake()->image('img3.webp', 800, 800);

        // Upload multiple images in ProductEdit
        Livewire::test(ProductEdit::class, ['product' => $product])
            ->set('form.new_images', [$file1, $file2, $file3])
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertCount(3, $product->media);
        $this->assertNotNull($product->primaryImage);

        // Now test setting a different primary image and removing one
        $mediaItems = $product->media()->orderBy('sort_order')->get();
        $secondMedia = $mediaItems[1];
        $thirdMedia = $mediaItems[2];

        Livewire::test(ProductEdit::class, ['product' => $product])
            ->call('setPrimaryMedia', $secondMedia->id)
            ->call('removeExistingMedia', $thirdMedia->id)
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertCount(2, $product->media);
        $this->assertSame($secondMedia->id, $product->primaryImage->id);
    }

    /**
     * Test filtering products by homepage featured status in ProductIndex.
     */
    public function test_filtering_products_by_homepage_featured_status(): void
    {
        $this->actingAs($this->admin);

        Product::factory()->create([
            'category_id' => $this->category->id,
            'name_ar' => 'منتج معروض في الرئيسية',
            'name_en' => 'Homepage Featured Fabric',
            'is_featured' => true,
        ]);

        Product::factory()->create([
            'category_id' => $this->category->id,
            'name_ar' => 'منتج داخلي عادي',
            'name_en' => 'Standard Non-Featured Fabric',
            'is_featured' => false,
        ]);

        Livewire::test(ProductIndex::class)
            ->set('filterFeatured', '1')
            ->assertSee('Homepage Featured Fabric')
            ->assertDontSee('Standard Non-Featured Fabric');

        Livewire::test(ProductIndex::class)
            ->set('filterFeatured', '0')
            ->assertSee('Standard Non-Featured Fabric')
            ->assertDontSee('Homepage Featured Fabric');
    }
}
