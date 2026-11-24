<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $nameEn = fake()->unique()->words(2, true);

        return [
            'parent_id' => null,
            'name_ar' => 'تصنيف ' . fake()->unique()->word(),
            'name_en' => ucfirst($nameEn),
            'slug_ar' => 'category-ar-' . Str::random(8),
            'slug_en' => Str::slug($nameEn) . '-' . Str::random(6),
            'description_ar' => 'وصف تجريبي للتصنيف',
            'description_en' => fake()->sentence(),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }
}
