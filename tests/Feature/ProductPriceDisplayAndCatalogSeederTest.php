<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\MarketResearchCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPriceDisplayAndCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_or_zero_price_is_hidden_across_frontend_and_valid_price_is_displayed(): void
    {
        $category = Category::factory()->create([
            'name_ar' => 'الجلابية الصعيدي',
            'name_en' => 'Galabeya',
            'slug_ar' => 'saidi-galabiya-ar',
            'slug_en' => 'saidi-galabiya-en',
            'is_active' => true,
        ]);

        $noPriceProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'جلابية صعيدي بلدي كلفة',
            'name_en' => "Sa'idi Baladi Galabiya (Kalfa Trim)",
            'slug_ar' => 'no-price-ar',
            'slug_en' => 'no-price-en',
            'price' => null,
            'status' => 'published',
        ]);

        $zeroPriceProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'جلابية صعيدي بلدي سكة حديد',
            'name_en' => "Sa'idi Baladi Galabiya (Sekka Hadid)",
            'slug_ar' => 'zero-price-ar',
            'slug_en' => 'zero-price-en',
            'price' => 0,
            'status' => 'published',
        ]);

        $pricedProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'منتج بسعر محدد',
            'name_en' => 'Priced Product',
            'slug_ar' => 'priced-ar',
            'slug_en' => 'priced-en',
            'price' => 455.25,
            'status' => 'published',
        ]);

        // 1. Product Details for NULL price -> no 0.00
        $detailNullAr = $this->get('/ar/products/' . $noPriceProduct->slug_ar);
        $detailNullAr->assertStatus(200);
        $detailNullAr->assertSee('جلابية صعيدي بلدي كلفة');
        $detailNullAr->assertDontSee('0.00');

        // 2. Product Details for 0.00 price -> no 0.00
        $detailZeroEn = $this->get('/en/products/' . $zeroPriceProduct->slug_en);
        $detailZeroEn->assertStatus(200);
        $detailZeroEn->assertDontSee('0.00');

        // 3. Product Details for valid price -> shows 455.25 SAR
        $detailPricedEn = $this->get('/en/products/' . $pricedProduct->slug_en);
        $detailPricedEn->assertStatus(200);
        $detailPricedEn->assertSee('455.25');
        $detailPricedEn->assertSee('SAR');

        // 4. Category page -> hides 0.00, shows 455.25 for priced product
        $catResponse = $this->get('/en/categories/' . $category->slug_en);
        $catResponse->assertStatus(200);
        $catResponse->assertDontSee('0.00');
        $catResponse->assertSee('455.25');
    }

    public function test_market_research_catalog_seeder_is_idempotent_and_respects_excluded_categories(): void
    {
        $categories = [
            ['name_ar' => 'الجلابية الصعيدي', 'name_en' => 'Galabeya'],
            ['name_ar' => 'الشال الصعيدي', 'name_en' => 'Upper Egyptian Shawl'],
            ['name_ar' => 'الدشداش', 'name_en' => 'Dishdasha'],
            ['name_ar' => 'المصري', 'name_en' => 'Egyptian Fabrics'],
            ['name_ar' => 'الأفرنجي', 'name_en' => 'Frangi Fabrics'],
            ['name_ar' => 'الشبشب', 'name_en' => 'Sandals'],
            ['name_ar' => 'التفصيلي', 'name_en' => 'Tailoring Fabrics'],
            ['name_ar' => 'الكوتية', 'name_en' => 'Kuwaiti Fabrics'],
            ['name_ar' => 'السعودي', 'name_en' => 'Saudi Fabrics'],
        ];

        foreach ($categories as $idx => $cat) {
            Category::factory()->create([
                'name_ar' => $cat['name_ar'],
                'name_en' => $cat['name_en'],
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);
        }

        $this->seed(MarketResearchCatalogSeeder::class);
        $this->seed(MarketResearchCatalogSeeder::class);

        // Total seeded products = 6 eligible categories * 2 = 12
        $this->assertSame(12, Product::count());

        foreach (['المصري', 'التفصيلي', 'الكوتية'] as $excludedName) {
            $excludedCat = Category::where('name_ar', $excludedName)->firstOrFail();
            $this->assertSame(0, $excludedCat->products()->count());
        }

        foreach (['الجلابية الصعيدي', 'الشال الصعيدي', 'الدشداش', 'الأفرنجي', 'الشبشب', 'السعودي'] as $eligibleName) {
            $eligibleCat = Category::where('name_ar', $eligibleName)->firstOrFail();
            $this->assertSame(2, $eligibleCat->products()->count());
        }

        foreach (Product::with(['features', 'media'])->get() as $product) {
            $this->assertNull($product->price);
            $this->assertCount(0, $product->media);
            $this->assertNotEmpty($product->name_ar);
            $this->assertNotEmpty($product->name_en);
            $this->assertNotEmpty($product->short_description_ar);
            $this->assertNotEmpty($product->short_description_en);
            $this->assertNotEmpty($product->description_ar);
            $this->assertNotEmpty($product->description_en);
            $this->assertGreaterThanOrEqual(3, $product->features->count());
            $this->assertLessThanOrEqual(4, $product->features->count());
        }
    }
}
