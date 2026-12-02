<?php

namespace Database\Factories;

use App\Models\Slider;
use Illuminate\Database\Eloquent\Factories\Factory;

class SliderFactory extends Factory
{
    protected $model = Slider::class;

    public function definition(): array
    {
        return [
            'page_key' => Slider::PAGE_HOME,
            'title_ar' => 'عنوان الشريحة ' . fake()->word(),
            'title_en' => fake()->sentence(3),
            'subtitle_ar' => 'عنوان فرعي ' . fake()->word(),
            'subtitle_en' => fake()->sentence(5),
            'description_ar' => 'وصف الشريحة ' . fake()->sentence(4),
            'description_en' => fake()->sentence(8),
            'button_text_ar' => 'تسوق الآن',
            'button_text_en' => 'Shop Now',
            'button_url' => '/collections',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
            'starts_at' => null,
            'ends_at' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
