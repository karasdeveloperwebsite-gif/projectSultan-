<?php

namespace Tests\Feature;

use App\Livewire\Frontend\ProductCatalog;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FrontendProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Catalog page returns 200 in both Arabic and English with Livewire component.
     */
    public function test_catalog_page_renders_successfully_in_both_locales(): void
    {
        $responseAr = $this->get('/ar/products');
        $responseAr->assertStatus(200);
        $responseAr->assertSeeLivewire(ProductCatalog::class);
        $responseAr->assertSee('كتالوج الأقمشة الفاخرة');

        $responseEn = $this->get('/en/products');
        $responseEn->assertStatus(200);
        $responseEn->assertSeeLivewire(ProductCatalog::class);
        $responseEn->assertSee('Luxury Fabric Catalog');
    }

    /**
     * Catalog renders published products and hides drafts/archived items.
     */
    public function test_catalog_shows_published_and_hides_drafts(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $published = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش صوف بريطاني فاخر',
            'name_en' => 'British Royal Wool',
            'status' => 'published',
        ]);

        $draft = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش مسودة غير معتمد',
            'name_en' => 'Draft Unapproved Weave',
            'status' => 'draft',
        ]);

        Livewire::test(ProductCatalog::class)
            ->assertSee($published->name_ar)
            ->assertDontSee($draft->name_ar);
    }

    /**
     * Search filter matches product name, SKU, and description.
     */
    public function test_catalog_search_filters_by_name_and_sku(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $productA = Product::factory()->create([
            'category_id' => $category->id,
            'name_en' => 'Royal Imperial Cashmere',
            'name_ar' => 'كشمير ملكي إمبراطوري',
            'sku' => 'SLT-ROYAL-100',
            'status' => 'published',
        ]);

        $productB = Product::factory()->create([
            'category_id' => $category->id,
            'name_en' => 'Light Summer Linen',
            'name_ar' => 'كتان صيفي خفيف',
            'sku' => 'SLT-LINEN-200',
            'status' => 'published',
        ]);

        // Search by SKU
        Livewire::test(ProductCatalog::class)
            ->set('search', 'ROYAL-100')
            ->assertSee($productA->name_ar)
            ->assertDontSee($productB->name_ar);

        // Search by Name
        Livewire::test(ProductCatalog::class)
            ->set('search', 'كتان')
            ->assertSee($productB->name_ar)
            ->assertDontSee($productA->name_ar);
    }

    /**
     * Filter by category limits results to that category.
     */
    public function test_catalog_filters_by_category(): void
    {
        $catA = Category::factory()->create(['name_ar' => 'أصواف', 'name_en' => 'Woolens', 'is_active' => true]);
        $catB = Category::factory()->create(['name_ar' => 'أقطان', 'name_en' => 'Cottons', 'is_active' => true]);

        $prodA = Product::factory()->create([
            'category_id' => $catA->id,
            'name_ar' => 'قماش صوف سوبر 180',
            'name_en' => 'Fine Wool 180s',
            'status' => 'published',
        ]);

        $prodB = Product::factory()->create([
            'category_id' => $catB->id,
            'name_ar' => 'قماش قطن جيزا مصري',
            'name_en' => 'Giza Cotton Weave',
            'status' => 'published',
        ]);

        Livewire::test(ProductCatalog::class)
            ->set('category', (string)$catA->id)
            ->assertSee($prodA->name_ar)
            ->assertDontSee($prodB->name_ar);
    }

    /**
     * Filter by collection limits results to that marketing collection.
     */
    public function test_catalog_filters_by_collection(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $col = Collection::factory()->create([
            'name_ar' => 'مجموعة كبار الشخصيات VIP',
            'name_en' => 'VIP Executive Selection',
            'status' => 'published',
        ]);

        $prodA = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش تنفيذي أول',
            'name_en' => 'Executive Fabric One',
            'status' => 'published',
        ]);

        $prodB = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش يومي اعتيادي',
            'name_en' => 'Casual Everyday Fabric',
            'status' => 'published',
        ]);

        $col->products()->attach($prodA->id);

        Livewire::test(ProductCatalog::class)
            ->set('collection', (string)$col->id)
            ->assertSee($prodA->name_ar)
            ->assertDontSee($prodB->name_ar);
    }

    /**
     * Sort by price ascending and descending.
     */
    public function test_catalog_sorts_by_price(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $cheap = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش اقتصادي خفيف',
            'name_en' => 'Economy Textile',
            'price' => 200.00,
            'status' => 'published',
        ]);

        $expensive = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش كشمير فائق الفخامة',
            'name_en' => 'Ultra Royal Cashmere',
            'price' => 5000.00,
            'status' => 'published',
        ]);

        // Ascending sort: cheap should be first, expensive last
        Livewire::test(ProductCatalog::class)
            ->set('sort', 'price_asc')
            ->assertViewHas('products', function ($products) use ($cheap, $expensive) {
                return $products->first()->id === $cheap->id
                    && $products->last()->id === $expensive->id;
            });

        // Descending sort: expensive should be first, cheap last
        Livewire::test(ProductCatalog::class)
            ->set('sort', 'price_desc')
            ->assertViewHas('products', function ($products) use ($cheap, $expensive) {
                return $products->first()->id === $expensive->id
                    && $products->last()->id === $cheap->id;
            });
    }

    /**
     * Filter by featured only shows only featured products.
     */
    public function test_catalog_filters_featured_only(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $featured = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش مميز متصدر',
            'name_en' => 'Star Featured Textile',
            'is_featured' => true,
            'status' => 'published',
        ]);

        $standard = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش اعتيادي غير مميز',
            'name_en' => 'Standard Regular Textile',
            'is_featured' => false,
            'status' => 'published',
        ]);

        Livewire::test(ProductCatalog::class)
            ->set('featuredOnly', true)
            ->assertSee($featured->name_ar)
            ->assertDontSee($standard->name_ar);
    }

    /**
     * Clear filters resets all applied parameters.
     */
    public function test_catalog_clear_filters(): void
    {
        Livewire::test(ProductCatalog::class)
            ->set('search', 'random-search')
            ->set('category', '1')
            ->set('featuredOnly', true)
            ->call('clearFilters')
            ->assertSet('search', '')
            ->assertSet('category', '')
            ->assertSet('featuredOnly', false);
    }

    /**
     * Empty state is rendered when search has no results.
     */
    public function test_catalog_empty_state_when_no_match(): void
    {
        Livewire::test(ProductCatalog::class)
            ->set('search', 'non-existent-fabric-query-xyz')
            ->assertSee(__('frontend.no_results_found'));
    }

    /**
     * Pagination correctly splits items across pages.
     */
    public function test_catalog_pagination(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        Product::factory()->count(15)->create([
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        Livewire::test(ProductCatalog::class)
            ->assertViewHas('products', function ($products) {
                return $products->total() === 15 && $products->perPage() === 12 && $products->count() === 12;
            })
            ->call('gotoPage', 2)
            ->assertViewHas('products', function ($products) {
                return $products->count() === 3;
            });
    }
}
