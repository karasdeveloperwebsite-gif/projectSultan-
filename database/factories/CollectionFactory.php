<?php

namespace Database\Factories;

use App\Models\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CollectionFactory extends Factory
{
    protected $model = Collection::class;

    public function definition(): array
    {
        $nameEn = fake()->unique()->words(2, true) . ' Collection';

        return [
            'name_ar' => 'مجموعة ' . fake()->unique()->word(),
            'name_en' => ucfirst($nameEn),
            'slug_ar' => 'collection-ar-' . Str::random(8),
            'slug_en' => Str::slug($nameEn) . '-' . Str::random(6),
            'description_ar' => 'وصف المجموعة المختارة',
            'description_en' => fake()->sentence(),
            'status' => 'published',
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(0, 50),
            'published_at' => now(),
        ];
    }
}
