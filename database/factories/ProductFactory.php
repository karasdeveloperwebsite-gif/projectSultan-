<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $nameEn = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name_ar' => 'قماش ' . fake()->unique()->word(),
            'name_en' => ucfirst($nameEn),
            'slug_ar' => 'product-ar-' . Str::random(8),
            'slug_en' => Str::slug($nameEn) . '-' . Str::random(6),
            'sku' => 'SKU-' . strtoupper(Str::random(8)),
            'short_description_ar' => 'نبذة مختصرة عن القماش',
            'short_description_en' => fake()->sentence(),
            'description_ar' => 'وصف تفصيلي كامل لأرقى الأقمشة',
            'description_en' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 50, 1500),
            'status' => 'published',
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(0, 100),
            'published_at' => now(),
        ];
    }
}
