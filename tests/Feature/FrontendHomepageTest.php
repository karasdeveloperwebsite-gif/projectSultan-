<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\GalleryItem;
use App\Models\HomeSection;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendHomepageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Homepage renders successfully with dynamic sliders.
     */
    public function test_homepage_renders_with_dynamic_sliders(): void
    {
        Slider::factory()->create([
            'title_ar' => 'أقمشة ملكية فاخرة',
            'title_en' => 'Royal Luxury Fabrics',
            'subtitle_ar' => 'أفضل الخامات الشتوية',
            'subtitle_en' => 'Best Winter Weaves',
            'button_text_ar' => 'اكتشف المزيد',
            'button_text_en' => 'Discover More',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('أقمشة ملكية فاخرة');
        $responseAr->assertSee('اكتشف المزيد');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Royal Luxury Fabrics');
        $responseEn->assertSee('Discover More');
    }

    /**
     * Homepage renders fallback hero section when no sliders exist.
     */
    public function test_homepage_renders_fallback_hero_when_no_sliders(): void
    {
        $response = $this->get('/ar');

        $response->assertStatus(200);
        $response->assertSee('أناقة النسيج الملكي');
        $response->assertSee('سلطان الأقمشة');
    }

    /**
     * Homepage renders featured categories with products count.
     */
    public function test_homepage_renders_featured_categories(): void
    {
        $category = Category::factory()->create([
            'name_ar' => 'أقمشة يابانية صيفية',
            'name_en' => 'Japanese Summer Cottons',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::factory()->count(3)->create([
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('أقمشة يابانية صيفية');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Japanese Summer Cottons');
    }

    /**
     * Homepage renders curated collections.
     */
    public function test_homepage_renders_curated_collections(): void
    {
        Collection::factory()->create([
            'name_ar' => 'مجموعة الصوف الإنجليزي السوبر 150',
            'name_en' => 'Super 150 English Wool Collection',
            'description_ar' => 'صوف خالص عالي النقاء',
            'description_en' => 'Pure refined virgin wool',
            'status' => 'published',
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('مجموعة الصوف الإنجليزي السوبر 150');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Super 150 English Wool Collection');
    }

    /**
     * Homepage renders featured products with the reusable product card.
     */
    public function test_homepage_renders_featured_products_with_product_card(): void
    {
        $category = Category::factory()->create([
            'name_ar' => 'جوخ وكشمير',
            'name_en' => 'Cashmere & Flannel',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'قماش كشمير كحلي ملكي',
            'name_en' => 'Royal Navy Cashmere Weave',
            'sku' => 'SLT-CSH-001',
            'price' => 1250.00,
            'status' => 'published',
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('قماش كشمير كحلي ملكي');
        $responseAr->assertSee('SLT-CSH-001');
        $responseAr->assertSee('1,250.00');
        $responseAr->assertSee('ر.س');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Royal Navy Cashmere Weave');
        $responseEn->assertSee('SLT-CSH-001');
        $responseEn->assertSee('1,250.00');
        $responseEn->assertSee('SAR');
    }

    /**
     * Homepage renders showroom gallery items.
     */
    public function test_homepage_renders_showroom_gallery(): void
    {
        GalleryItem::factory()->create([
            'title_ar' => 'لقطة مقربة لملمس النسيج',
            'title_en' => 'Close up texture weave',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('لقطة مقربة لملمس النسيج');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Close up texture weave');
    }

    /**
     * Homepage renders dynamic database-configured sections.
     */
    public function test_homepage_renders_dynamic_home_sections(): void
    {
        HomeSection::create([
            'section_key' => 'custom_trust_banner',
            'title_ar' => 'ضمان سلطان الأصلي للأقمشة',
            'title_en' => 'Sultan Authentic Fabric Guarantee',
            'configuration' => [
                'subtitle' => 'شهادات المنشأ الأصلية لكل طاقة قماش نوردها.',
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('ضمان سلطان الأصلي للأقمشة');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Sultan Authentic Fabric Guarantee');
    }

    /**
     * Homepage handles completely empty datasets gracefully without crashing.
     */
    public function test_homepage_handles_empty_dataset_gracefully(): void
    {
        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('lang="ar"', false);

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('lang="en"', false);
    }

    /**
     * Homepage renders the redesigned editorial CTA section with official Sultan portrait.
     */
    public function test_homepage_renders_editorial_cta_section_with_official_portrait(): void
    {
        $responseAr = $this->get('/ar');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('https://res.cloudinary.com/uyy2g9kj/image/upload/v1795719413/Crowned_Sultan_Fabrics_Portrait.png', false);
        $responseAr->assertSee('أناقة تليق بك...');
        $responseAr->assertSee('وتفاصيل تصنع الفرق');
        $responseAr->assertSee('اكتشف عالم سلطان الأقمشة، حيث تلتقي جودة الخامات مع أصالة التصميم');
        $responseAr->assertSee('اكتشف مجموعتنا');
        $responseAr->assertSee('A SULTAN STORY');

        $responseEn = $this->get('/en');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('https://res.cloudinary.com/uyy2g9kj/image/upload/v1795719413/Crowned_Sultan_Fabrics_Portrait.png', false);
        $responseEn->assertSee('Made to move');
        $responseEn->assertSee('with you.');
        $responseEn->assertSee('EXPLORE THE COLLECTION');
        $responseEn->assertSee('A SULTAN STORY');
    }
}
