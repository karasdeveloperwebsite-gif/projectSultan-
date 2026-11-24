<?php

namespace Tests\Feature;

use App\Livewire\Admin\Products\ProductCreate;
use App\Livewire\Admin\Products\ProductEdit;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductFeature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductFeaturesAndCrudBugTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->category = Category::factory()->create(['name_en' => 'Italian Silks', 'name_ar' => 'حرير إيطالي']);
    }

    public function test_can_create_product_with_features_and_media(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('fabric.jpg');

        Livewire::actingAs($this->admin)
            ->test(ProductCreate::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.name_en', 'Imperial Royal Velvet')
            ->set('form.name_ar', 'مخمل ملكي إمبراطوري')
            ->set('form.price', '340.50')
            ->set('form.sku', 'SLT-VLV-001')
            ->set('form.status', 'published')
            ->set('form.is_featured', true)
            ->set('form.image_source', 'local')
            ->set('form.image_file', $image)
            ->call('addFeature')
            ->set('form.features.0.key_ar', 'نوع القماش')
            ->set('form.features.0.key_en', 'Fabric Type')
            ->set('form.features.0.value_ar', 'مخمل حريري ناعم')
            ->set('form.features.0.value_en', 'Soft Silk Velvet')
            ->set('form.features.0.sort_order', 1)
            ->call('addFeature')
            ->set('form.features.1.key_ar', 'بلد المنشأ')
            ->set('form.features.1.key_en', 'Country of Origin')
            ->set('form.features.1.value_ar', 'إيطاليا')
            ->set('form.features.1.value_en', 'Italy')
            ->set('form.features.1.sort_order', 2)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));

        $product = Product::where('sku', 'SLT-VLV-001')->firstOrFail();
        $this->assertEquals('Imperial Royal Velvet', $product->name_en);
        $this->assertEquals('مخمل ملكي إمبراطوري', $product->name_ar);
        $this->assertEquals(340.50, $product->price);
        $this->assertTrue($product->is_featured);

        // Check Media
        $this->assertNotNull($product->primaryImage);
        $this->assertEquals('local', $product->primaryImage->source);
        Storage::disk('public')->assertExists($product->primaryImage->path);

        // Check Features
        $this->assertCount(2, $product->features);
        $this->assertEquals('نوع القماش', $product->features[0]->key_ar);
        $this->assertEquals('Fabric Type', $product->features[0]->key_en);
        $this->assertEquals('إيطاليا', $product->features[1]->value_ar);
        $this->assertEquals('Italy', $product->features[1]->value_en);
    }

    public function test_product_create_handles_empty_strings_without_type_error(): void
    {
        Livewire::actingAs($this->admin)
            ->test(ProductCreate::class)
            ->set('form.category_id', (string) $this->category->id)
            ->set('form.name_en', 'Sample Cotton')
            ->set('form.name_ar', 'قطن تجريبي')
            ->set('form.price', '') // empty string from input[type=number]
            ->set('form.sort_order', '')
            ->set('form.image_source', 'external')
            ->set('form.image_url', '')
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('name_en', 'Sample Cotton')->firstOrFail();
        $this->assertNull($product->price);
        $this->assertEquals(0, $product->sort_order);
    }

    public function test_product_edit_updates_features_and_removes_deleted_rows(): void
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);
        $product->features()->create([
            'key_ar' => 'الوزن',
            'key_en' => 'Weight',
            'value_ar' => '250 جرام',
            'value_en' => '250 gsm',
            'sort_order' => 1,
        ]);
        $product->features()->create([
            'key_ar' => 'العرض',
            'key_en' => 'Width',
            'value_ar' => '150 سم',
            'value_en' => '150 cm',
            'sort_order' => 2,
        ]);

        $this->assertCount(2, $product->features);

        // Remove feature index 0 (Weight) and add a new one (Care)
        Livewire::actingAs($this->admin)
            ->test(ProductEdit::class, ['product' => $product])
            ->call('removeFeature', 0)
            ->call('addFeature')
            ->set('form.features.1.key_ar', 'تعليمات الغسيل')
            ->set('form.features.1.key_en', 'Care Instructions')
            ->set('form.features.1.value_ar', 'تنظيف جاف فقط')
            ->set('form.features.1.value_en', 'Dry clean only')
            ->set('form.features.1.sort_order', 3)
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertCount(2, $product->features);
        $this->assertEquals('Width', $product->features[0]->key_en);
        $this->assertEquals('Care Instructions', $product->features[1]->key_en);
    }

    public function test_product_feature_localized_accessors(): void
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);
        $feature = $product->features()->create([
            'key_ar' => 'النقش',
            'key_en' => 'Pattern',
            'value_ar' => 'سادة فاخر',
            'value_en' => 'Plain Luxury',
            'sort_order' => 1,
        ]);

        app()->setLocale('ar');
        $this->assertEquals('النقش', $feature->key);
        $this->assertEquals('سادة فاخر', $feature->value);

        app()->setLocale('en');
        $this->assertEquals('Pattern', $feature->key);
        $this->assertEquals('Plain Luxury', $feature->value);
    }

    public function test_deleting_product_cascades_features_deletion(): void
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);
        $feature = $product->features()->create([
            'key_ar' => 'النسيج',
            'key_en' => 'Weave',
            'value_ar' => 'جاكار',
            'value_en' => 'Jacquard',
            'sort_order' => 1,
        ]);

        $featureId = $feature->id;
        $this->assertDatabaseHas('product_features', ['id' => $featureId]);

        $product->delete();
        $this->assertDatabaseMissing('product_features', ['id' => $featureId]);
    }
}
