<?php

namespace Database\Factories;

use App\Models\HomeSection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class HomeSectionFactory extends Factory
{
    protected $model = HomeSection::class;

    public function definition(): array
    {
        return [
            'section_key' => 'section_' . Str::random(6),
            'title_ar' => 'قسم ' . fake()->word(),
            'title_en' => fake()->words(2, true),
            'configuration' => ['limit' => 8, 'layout' => 'grid'],
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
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
