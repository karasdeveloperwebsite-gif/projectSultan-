<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCollectionsHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_collections_hub_uses_the_new_customer_facing_name_in_both_locales(): void
    {
        $this->get('/ar/categories')->assertOk()->assertSee('اكتشف تشكيلات سلطان')->assertSee('تشكيلاتنا');
        $this->get('/en/categories')->assertOk()->assertSee("Discover Sultan&#039;s Collections", false)->assertSee('Our Collections');
    }

    public function test_parent_page_shows_active_subcategories_and_all_and_only_related_products(): void
    {
        $parent = Category::where('slug_en', 'galabiyas')->firstOrFail();
        $child = Category::factory()->create([
            'parent_id' => $parent->id,
            'name_ar' => 'جلابية سعودية',
            'name_en' => 'Saudi Galabiya',
            'slug_ar' => 'saudi-galabiya-ar',
            'slug_en' => 'saudi-galabiya-en',
        ]);
        $inactiveChild = Category::factory()->create(['parent_id' => $parent->id, 'is_active' => false]);
        $direct = Product::factory()->create(['category_id' => $parent->id, 'name_en' => 'Parent Direct Product']);
        $nested = Product::factory()->create(['category_id' => $child->id, 'name_en' => 'Saudi Child Product']);
        Product::factory()->create(['category_id' => $inactiveChild->id, 'name_en' => 'Inactive Child Product']);
        $unrelated = Category::factory()->create();
        Product::factory()->create(['category_id' => $unrelated->id, 'name_en' => 'Unrelated Shawl Product']);

        $this->get('/en/categories/galabiyas')
            ->assertOk()
            ->assertSee('Saudi Galabiya')
            ->assertSee($direct->name_en)
            ->assertSee($nested->name_en)
            ->assertDontSee('Inactive Child Product')
            ->assertDontSee('Unrelated Shawl Product');

        $this->get('/en/categories/saudi-galabiya-en')
            ->assertOk()
            ->assertSee($nested->name_en)
            ->assertDontSee($direct->name_en)
            ->assertDontSee('Unrelated Shawl Product');
    }
}
