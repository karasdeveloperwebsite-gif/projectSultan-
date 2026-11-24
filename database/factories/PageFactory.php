<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        $titleEn = fake()->unique()->words(2, true);

        return [
            'title_ar' => 'صفحة ' . fake()->unique()->word(),
            'title_en' => ucfirst($titleEn),
            'slug_ar' => 'page-ar-' . Str::random(8),
            'slug_en' => Str::slug($titleEn) . '-' . Str::random(6),
            'content_ar' => 'محتوى الصفحة باللغة العربية',
            'content_en' => fake()->paragraphs(2, true),
            'meta_title_ar' => 'عنوان سيو',
            'meta_title_en' => 'SEO Title',
            'meta_description_ar' => 'وصف سيو',
            'meta_description_en' => 'SEO Description',
            'status' => 'published',
            'published_at' => now(),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
