<?php

namespace Tests\Feature;

use App\Livewire\Admin\Products\ProductCreate;
use App\Livewire\Admin\Products\ProductEdit;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductMultipleExternalUrlsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->category = Category::factory()->create(['is_active' => true]);
    }

    public function test_create_product_with_three_external_urls_and_prevent_duplicates(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_ar', 'قماش روابط متعددة')
            ->set('form.name_en', 'Multi External URLs Fabric')
            ->set('form.status', 'published')
            ->call('addExternalUrl')
            ->call('addExternalUrl')
            ->set('form.new_external_urls.0', 'https://example.com/img1.jpg')
            ->set('form.new_external_urls.1', 'https://example.com/img2.jpg')
            ->set('form.new_external_urls.2', 'https://example.com/img3.jpg')
            ->call('addExternalUrl')
            ->set('form.new_external_urls.3', 'https://example.com/img2.jpg') // duplicate
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('name_en', 'Multi External URLs Fabric')->firstOrFail();
        $this->assertCount(3, $product->media);
        $this->assertSame(
            ['https://example.com/img1.jpg', 'https://example.com/img2.jpg', 'https://example.com/img3.jpg'],
            $product->media()->orderBy('sort_order')->pluck('external_url')->all()
        );
        $this->assertTrue((bool) $product->media()->where('external_url', 'https://example.com/img1.jpg')->first()->is_primary);

        // Verify all 3 display on frontend product page
        $response = $this->get('/en/products/' . $product->slug_en);
        $response->assertStatus(200);
        $response->assertSee('https://example.com/img1.jpg', false);
        $response->assertSee('https://example.com/img2.jpg', false);
        $response->assertSee('https://example.com/img3.jpg', false);
    }

    public function test_create_product_with_local_uploads_and_two_external_urls(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_ar', 'قماش مختلط')
            ->set('form.name_en', 'Mixed Media Fabric')
            ->set('form.status', 'published')
            ->set('form.new_images', [
                UploadedFile::fake()->image('local1.jpg', 600, 600),
                UploadedFile::fake()->image('local2.jpg', 600, 600),
            ])
            ->call('addExternalUrl')
            ->set('form.new_external_urls.0', 'https://example.com/ext1.jpg')
            ->set('form.new_external_urls.1', 'https://example.com/ext2.jpg')
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('name_en', 'Mixed Media Fabric')->firstOrFail();
        $this->assertCount(4, $product->media);
        $this->assertSame(2, $product->media()->where('source', 'local')->count());
        $this->assertSame(2, $product->media()->where('source', 'external')->count());
    }

    public function test_edit_product_add_remove_edit_and_set_primary_external_urls(): void
    {
        $this->actingAs($this->admin);

        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'published',
        ]);
        $m1 = $product->media()->create([
            'source' => 'external',
            'external_url' => 'https://example.com/orig1.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // Add another external URL, edit existing URL, and set new one as primary on next edit
        Livewire::test(ProductEdit::class, ['product' => $product])
            ->set('form.existing_media.0.external_url', 'https://example.com/orig1-edited.jpg')
            ->set('form.new_external_urls.0', 'https://example.com/added2.jpg')
            ->call('save', true)
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertCount(2, $product->media);
        $this->assertSame('https://example.com/orig1-edited.jpg', $m1->fresh()->external_url);

        $m2 = $product->media()->where('external_url', 'https://example.com/added2.jpg')->firstOrFail();

        // Set m2 as primary and remove m1
        Livewire::test(ProductEdit::class, ['product' => $product])
            ->call('setPrimaryMedia', $m2->id)
            ->call('removeExistingMedia', $m1->id)
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertCount(1, $product->media);
        $this->assertTrue((bool) $m2->fresh()->is_primary);

        // Save without changing images preserves m2
        Livewire::test(ProductEdit::class, ['product' => $product])
            ->set('form.name_en', 'Preserved Media Product')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertCount(1, $product->fresh()->media);
    }

    public function test_invalid_external_urls_produce_validation_errors(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_ar', 'اختبار رابط غير صالح')
            ->set('form.name_en', 'Invalid URL Test')
            ->set('form.status', 'draft')
            ->call('addExternalUrl')
            ->set('form.new_external_urls.0', 'https://example.com/valid.jpg')
            ->set('form.new_external_urls.1', 'not-a-valid-url')
            ->call('save')
            ->assertHasErrors(['form.new_external_urls.1']);
    }

    public function test_about_story_hero_renders_without_a_breadcrumb_in_both_locales(): void
    {
        Slider::factory()->create([
            'page_key' => Slider::PAGE_ABOUT,
            'title_ar' => 'سلايدر من نحن',
            'title_en' => 'About Hero Slide',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $ar = $this->get('/ar/about');
        $ar->assertStatus(200);
        $ar->assertSeeInOrder(['سلايدر من نحن', 'وراء كل قطعة.. حكاية'], false);
        $ar->assertDontSee('aria-label="Breadcrumb"', false);

        $en = $this->get('/en/about');
        $en->assertStatus(200);
        $en->assertSeeInOrder(['About Hero Slide', 'Behind Every Piece, There Is a Story.'], false);
        $en->assertDontSee('aria-label="Breadcrumb"', false);
    }
}
