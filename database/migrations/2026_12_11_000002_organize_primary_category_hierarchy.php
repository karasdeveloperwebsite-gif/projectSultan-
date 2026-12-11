<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Group the existing catalog under the three customer-facing collections.
     * Existing category and product IDs/media are deliberately preserved.
     */
    public function up(): void
    {
        $now = now();
        $parents = [
            ['name_ar' => 'الجلاليب', 'name_en' => 'Galabiyas', 'slug_ar' => 'الجلاليب', 'slug_en' => 'galabiyas', 'description_ar' => 'تشكيلة الجلاليب العربية الأصيلة بتفاصيلها المتنوعة.', 'description_en' => 'Traditional galabiyas with distinctive regional styles.', 'sort_order' => 1],
            ['name_ar' => 'الشيلان', 'name_en' => 'Shawls', 'slug_ar' => 'الشيلان', 'slug_en' => 'shawls', 'description_ar' => 'شيلان مختارة لتكمل أناقتك بلمسة أصيلة.', 'description_en' => 'Traditional shawls chosen to complete your look.', 'sort_order' => 2],
            ['name_ar' => 'الشباشب', 'name_en' => 'Sandals', 'slug_ar' => 'الشباشب', 'slug_en' => 'sandals-collection', 'description_ar' => 'شبشب مريح بتصميم يليق بالأناقة العربية.', 'description_en' => 'Comfortable sandals with a refined traditional style.', 'sort_order' => 3],
        ];

        foreach ($parents as $parent) {
            DB::table('categories')->updateOrInsert(
                ['slug_en' => $parent['slug_en']],
                [...$parent, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $parentIds = DB::table('categories')->whereIn('slug_en', ['galabiyas', 'shawls', 'sandals-collection'])->pluck('id', 'slug_en');
        $groups = [
            'galabiyas' => ['Galabeya', 'Dishdasha', 'Egyptian Fabrics', 'Frangi Fabrics', 'Tailoring Fabrics', 'Kuwaiti Fabrics', 'Saudi Fabrics'],
            'shawls' => ['Upper Egyptian Shawl'],
            'sandals-collection' => ['Sandals'],
        ];

        foreach ($groups as $parentSlug => $childSlugs) {
            DB::table('categories')
                ->where(function ($query) use ($childSlugs) {
                    $query->whereIn('slug_en', $childSlugs)->orWhereIn('name_en', $childSlugs);
                })
                ->whereNull('parent_id')
                ->update(['parent_id' => $parentIds[$parentSlug], 'updated_at' => $now]);
        }
    }

    /**
     * Detach only the catalog categories grouped by this migration. Retain
     * parent records if they gained content or references after deployment.
     */
    public function down(): void
    {
        $parentIds = DB::table('categories')->whereIn('slug_en', ['galabiyas', 'shawls', 'sandals-collection'])->pluck('id');

        $mappedNames = [
            'Galabeya', 'Dishdasha', 'Egyptian Fabrics', 'Frangi Fabrics',
            'Tailoring Fabrics', 'Kuwaiti Fabrics', 'Saudi Fabrics', 'Upper Egyptian Shawl', 'Sandals',
        ];
        DB::table('categories')
            ->where(function ($query) use ($mappedNames) {
                $query->whereIn('slug_en', $mappedNames)->orWhereIn('name_en', $mappedNames);
            })
            ->whereIn('parent_id', $parentIds)
            ->update(['parent_id' => null, 'updated_at' => now()]);

        foreach ($parentIds as $parentId) {
            $hasChildren = DB::table('categories')->where('parent_id', $parentId)->exists();
            $hasProducts = DB::table('products')->where('category_id', $parentId)->exists();
            $hasMedia = DB::table('media')->where('mediable_type', \App\Models\Category::class)->where('mediable_id', $parentId)->exists();

            if (! $hasChildren && ! $hasProducts && ! $hasMedia) {
                DB::table('categories')->where('id', $parentId)->delete();
            }
        }
    }
};
