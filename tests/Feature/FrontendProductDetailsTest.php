<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductFeature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendProductDetailsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Product details page renders successfully with Arabic slug.
     */
    public function test_product_details_renders_with_arabic_slug(): void
    {
        $category = Category::factory()->create(['name_ar' => 'أصواف ملكية', 'is_active' => true]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش كشمير إنجليزي نادر',
            'name_en' => 'Rare English Cashmere Weave',
            'slug_ar' => 'rare-english-cashmere-ar',
            'slug_en' => 'rare-english-cashmere-en',
            'sku' => 'CSH-ENG-777',
            'price' => 3500.00,
            'short_description_ar' => 'نبذة عن فخامة الكشمير الإنجليزي الأصيل',
            'status' => 'published',
        ]);

        ProductFeature::create([
            'product_id' => $product->id,
            'key_ar' => 'بلد المنشأ',
            'key_en' => 'Origin',
            'value_ar' => 'بريطانيا العظمى',
            'value_en' => 'United Kingdom',
            'sort_order' => 1,
        ]);

        $response = $this->get('/ar/products/rare-english-cashmere-ar');

        $response->assertStatus(200);
        $response->assertSee('قماش كشمير إنجليزي نادر');
        $response->assertSee('CSH-ENG-777');
        $response->assertSee('3,500.00');
        $response->assertSee('ر.س');
        $response->assertSee('بلد المنشأ');
        $response->assertSee('بريطانيا العظمى');
        $response->assertSee('أصواف ملكية');
    }

    /**
     * Product details page renders successfully with English slug.
     */
    public function test_product_details_renders_with_english_slug(): void
    {
        $category = Category::factory()->create(['name_en' => 'Royal Woolens', 'is_active' => true]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'صوف سوبر 160',
            'name_en' => 'Super 160s Royal Wool',
            'slug_ar' => 'super-160s-wool-ar',
            'slug_en' => 'super-160s-wool-en',
            'sku' => 'WOL-160-SUP',
            'price' => 1800.00,
            'status' => 'published',
        ]);

        $response = $this->get('/en/products/super-160s-wool-en');

        $response->assertStatus(200);
        $response->assertSee('Super 160s Royal Wool');
        $response->assertSee('WOL-160-SUP');
        $response->assertSee('1,800.00');
        $response->assertSee('SAR');
    }

    /**
     * Draft product returns 404 response.
     */
    public function test_draft_product_returns_404(): void
    {
        $product = Product::factory()->create([
            'slug_ar' => 'draft-fabric-test-ar',
            'slug_en' => 'draft-fabric-test-en',
            'status' => 'draft',
        ]);

        $this->get('/ar/products/draft-fabric-test-ar')->assertStatus(404);
        $this->get('/en/products/draft-fabric-test-en')->assertStatus(404);
    }

    /**
     * Nonexistent slug returns 404 response.
     */
    public function test_nonexistent_slug_returns_404(): void
    {
        $this->get('/ar/products/completely-non-existent-fabric-slug')->assertStatus(404);
        $this->get('/en/products/completely-non-existent-fabric-slug')->assertStatus(404);
    }

    /**
     * Related fabrics in the same category are displayed.
     */
    public function test_related_products_displayed(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $mainProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'القماش الرئيسي المختار',
            'slug_ar' => 'main-fabric-ar',
            'slug_en' => 'main-fabric-en',
            'status' => 'published',
        ]);

        $relatedProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش ذو صلة مقترح',
            'slug_ar' => 'related-fabric-ar',
            'slug_en' => 'related-fabric-en',
            'status' => 'published',
        ]);

        $response = $this->get('/ar/products/main-fabric-ar');

        $response->assertStatus(200);
        $response->assertSee('القماش الرئيسي المختار');
        $response->assertSee('قماش ذو صلة مقترح');
    }

    public function test_related_products_can_come_from_a_shared_collection_without_unrelated_padding(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $otherCategory = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['category_id' => $category->id, 'slug_ar' => 'collection-main-ar', 'slug_en' => 'collection-main-en']);
        $related = Product::factory()->create(['category_id' => $otherCategory->id, 'name_ar' => 'منتج من المجموعة نفسها']);
        $unrelated = Product::factory()->create(['category_id' => $otherCategory->id, 'name_ar' => 'منتج غير مرتبط']);
        $collection = Collection::factory()->create(['status' => 'published']);
        $collection->products()->attach($product);
        $collection->products()->attach($related);

        $response = $this->get('/ar/products/collection-main-ar');

        $response->assertOk()
            ->assertSee('منتج من المجموعة نفسها')
            ->assertDontSee('منتج غير مرتبط');
        $this->assertNotSame($related->id, $unrelated->id);
    }

    public function test_gallery_and_colors_only_render_verified_product_data(): void
    {
        $product = Product::factory()->create([
            'name_ar' => 'قماش موثق الصور والألوان',
            'slug_ar' => 'verified-gallery-colors-ar',
            'slug_en' => 'verified-gallery-colors-en',
            'status' => 'published',
        ]);
        $product->media()->create([
            'source' => 'external',
            'external_url' => 'https://media.example.test/verified-fabric.jpg',
            'alt_text_ar' => 'نسيج القماش الفعلي',
            'is_primary' => true,
        ]);
        $product->media()->create([
            'source' => 'external',
            'external_url' => 'https://media.example.test/demo.mp4',
        ]);
        $navy = ProductColor::create(['name_ar' => 'كحلي موثق', 'name_en' => 'Verified Navy', 'hex' => '#172B4D', 'is_active' => true]);
        $unassigned = ProductColor::create(['name_ar' => 'أحمر غير مرتبط', 'name_en' => 'Unassigned Red', 'hex' => '#A83232', 'is_active' => true]);
        $product->colors()->attach($navy);

        $response = $this->get('/ar/products/verified-gallery-colors-ar');

        $response->assertOk()
            ->assertSee('https://media.example.test/verified-fabric.jpg')
            ->assertDontSee('https://media.example.test/demo.mp4')
            ->assertSee('كحلي موثق')
            ->assertDontSee('أحمر غير مرتبط');
    }

    public function test_empty_optional_product_sections_and_unverified_claims_are_hidden(): void
    {
        \App\Models\Setting::set('whatsapp_number', null);
        $product = Product::factory()->create([
            'name_ar' => 'منتج بلا مواصفات إضافية',
            'slug_ar' => 'minimal-product-ar',
            'slug_en' => 'minimal-product-en',
            'price' => null,
            'short_description_ar' => null,
            'description_ar' => null,
            'status' => 'published',
        ]);

        $response = $this->get('/ar/products/minimal-product-ar');

        $response->assertOk()
            ->assertSee('منتج بلا مواصفات إضافية')
            ->assertDontSee(__('frontend.available_colors'))
            ->assertDontSee(__('frontend.product_highlights'))
            ->assertDontSee(__('frontend.in_stock_badge'))
            ->assertDontSee(__('frontend.fabric_care'))
            ->assertDontSee('0.00');
    }

    /**
     * WhatsApp inquiry button renders and includes fabric inquiry URL.
     */
    public function test_whatsapp_inquiry_button_rendered(): void
    {
        \App\Models\Setting::set('whatsapp_number', '+966501234567');

        $product = Product::factory()->create([
            'name_ar' => 'قماش قطن سويسري',
            'slug_ar' => 'swiss-cotton-ar',
            'slug_en' => 'swiss-cotton-en',
            'sku' => 'SWS-COT-099',
            'status' => 'published',
        ]);

        $response = $this->get('/ar/products/swiss-cotton-ar');

        $response->assertStatus(200);
        $response->assertSee('wa.me/966501234567');
        $response->assertSee('SWS-COT-099');
    }

    /**
     * Language switcher alternate URL seamlessly translates between localized slugs.
     */
    public function test_alternate_url_translates_between_localized_slugs(): void
    {
        $product = Product::factory()->create([
            'name_ar' => 'قماش كتان إيطالي',
            'name_en' => 'Italian Linen Fabric',
            'slug_ar' => 'italian-linen-slug-ar',
            'slug_en' => 'italian-linen-slug-en',
            'status' => 'published',
        ]);

        // When visiting Arabic page, alternate URL for English should use slug_en
        $this->get('/ar/products/italian-linen-slug-ar');
        $altEn = alternate_url('en');
        $this->assertStringContainsString('/en/products/italian-linen-slug-en', $altEn);

        // When visiting English page, alternate URL for Arabic should use slug_ar
        $this->get('/en/products/italian-linen-slug-en');
        $altAr = alternate_url('ar');
        $this->assertStringContainsString('/ar/products/italian-linen-slug-ar', $altAr);
    }
}
