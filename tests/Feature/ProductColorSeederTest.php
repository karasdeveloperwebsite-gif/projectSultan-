<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductColor;
use Database\Seeders\ProductColorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductColorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_color_palette_seeds_idempotently_and_only_assigns_explicit_product_colors(): void
    {
        $silk = Product::factory()->create(['sku' => 'SLK-IT-101']);
        $wool = Product::factory()->create(['sku' => 'WOL-EN-204']);
        $unclassified = Product::factory()->create(['sku' => 'UNVERIFIED-01']);
        $existingCustomColor = ProductColor::create([
            'name_ar' => 'لون إدارة خاص',
            'name_en' => 'Admin Custom',
            'hex' => '#123456',
            'is_active' => true,
        ]);
        $unclassified->colors()->attach($existingCustomColor);

        app(ProductColorSeeder::class)->run();
        app(ProductColorSeeder::class)->run();

        $this->assertSame(32, ProductColor::count());
        $this->assertDatabaseHas('product_color_product', [
            'product_id' => $silk->id,
            'product_color_id' => ProductColor::where('name_en', 'Navy')->value('id'),
        ]);
        $this->assertDatabaseHas('product_color_product', [
            'product_id' => $wool->id,
            'product_color_id' => ProductColor::where('name_en', 'Charcoal')->value('id'),
        ]);
        $this->assertSame([$existingCustomColor->id], $unclassified->fresh()->colors->pluck('id')->all());
        $this->assertSame(1, $silk->fresh()->colors()->count());
        $this->assertSame(1, $wool->fresh()->colors()->count());
    }
}
