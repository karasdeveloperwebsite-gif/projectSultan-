<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Database\Seeder;

class ProductColorSeeder extends Seeder
{
    /**
     * Catalog palette only. Products remain unclassified unless verified by
     * explicit product data or a product-specific admin assignment.
     */
    private const COLORS = [
        ['أسود', 'Black', '#222222'],
        ['أبيض', 'White', '#FFFFFF'],
        ['أوف وايت', 'Off White', '#F5F0E8'],
        ['سكري', 'Cream', '#F1E4C8'],
        ['بيج', 'Beige', '#D8C3A5'],
        ['جملي', 'Camel', '#B58A5A'],
        ['بني', 'Brown', '#795548'],
        ['بني غامق', 'Dark Brown', '#49352A'],
        ['رصاصي', 'Gray', '#858585'],
        ['رصاصي فاتح', 'Light Gray', '#C4C4C4'],
        ['فحمي', 'Charcoal', '#3B3B3B'],
        ['فضي', 'Silver', '#BFC3C7'],
        ['كحلي', 'Navy', '#172B4D'],
        ['أزرق', 'Blue', '#2864A5'],
        ['أزرق سماوي', 'Sky Blue', '#87BCE0'],
        ['أزرق ملكي', 'Royal Blue', '#244A9B'],
        ['لبني', 'Light Blue', '#B7D7E8'],
        ['زيتي', 'Olive', '#687044'],
        ['أخضر', 'Green', '#426B45'],
        ['أخضر غامق', 'Dark Green', '#244A35'],
        ['أخضر زمردي', 'Emerald Green', '#176B55'],
        ['نبيتي', 'Burgundy', '#702B3A'],
        ['أحمر', 'Red', '#A83232'],
        ['خمري', 'Maroon', '#592331'],
        ['موف', 'Mauve', '#987B9A'],
        ['بنفسجي', 'Purple', '#705080'],
        ['وردي', 'Pink', '#DDA3AD'],
        ['ذهبي', 'Gold', '#C5A46D'],
        ['نحاسي', 'Copper', '#A85F3D'],
        ['أصفر', 'Yellow', '#D9B64C'],
        ['مستردة', 'Mustard', '#B58B35'],
    ];

    /**
     * These two SKUs contain explicit, unambiguous color names in their
     * existing bilingual product data. No other products are inferred.
     */
    private const VERIFIED_PRODUCT_COLORS = [
        'SLK-IT-101' => ['Navy'],
        'WOL-EN-204' => ['Charcoal'],
    ];

    public function run(): void
    {
        $colors = [];

        foreach (self::COLORS as $index => [$nameAr, $nameEn, $hex]) {
            $colors[$nameEn] = ProductColor::firstOrCreate(
                ['name_en' => $nameEn],
                [
                    'name_ar' => $nameAr,
                    'hex' => $hex,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach (self::VERIFIED_PRODUCT_COLORS as $sku => $colorNames) {
            $product = Product::where('sku', $sku)->first();
            if (! $product) {
                continue;
            }

            $product->colors()->syncWithoutDetaching(
                collect($colorNames)->map(fn (string $name) => $colors[$name]->id)->all()
            );
        }
    }
}
