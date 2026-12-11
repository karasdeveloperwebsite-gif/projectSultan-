<?php

namespace Tests\Feature;

use App\Livewire\Admin\Pages\PageEdit;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AboutUsPageRedesignTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Page $aboutPage;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::factory()->admin()->create();

        // Create official About Us page with system_key
        $this->aboutPage = Page::factory()->create([
            'system_key' => Page::SYSTEM_ABOUT,
            'title_ar' => 'من نحن — سلطان الأقمشة',
            'title_en' => 'About Us — Sultan Fabrics',
            'slug_ar' => 'من-نحن',
            'slug_en' => 'about-us',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function test_about_us_page_renders_successfully_in_arabic_and_english(): void
    {
        // 1. Arabic rendering
        $responseAr = $this->get('/ar/about');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('سلطان الأقمشة');

        // 2. English rendering
        $responseEn = $this->get('/en/about');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Sultan Fabrics');
    }

    public function test_about_products_use_real_alternatives_and_link_to_localized_product_details(): void
    {
        $this->aboutPage->sections()->create([
            'section_key' => 'about_products_test',
            'type' => PageSection::TYPE_FEATURED_PRODUCTS,
            'title_ar' => 'منتجاتنا',
            'title_en' => 'Our Products',
            'is_active' => true,
            'sort_order' => 1,
            'configuration' => ['limit' => 8],
        ]);

        $featuredHomeProduct = Product::factory()->create([
            'name_ar' => 'منتج الرئيسية المميز',
            'name_en' => 'Featured Home Product',
            'is_featured' => true,
            'created_at' => now()->subDays(2),
        ]);
        $latestHomeProduct = Product::factory()->create([
            'name_ar' => 'أحدث منتج الرئيسية',
            'name_en' => 'Latest Home Product',
            'created_at' => now(),
        ]);
        for ($index = 1; $index < 8; $index++) {
            Product::factory()->create(['created_at' => now()->subHours($index)]);
        }
        $alternative = Product::factory()->create([
            'name_ar' => 'منتج بديل حقيقي',
            'name_en' => 'Real Alternative Product',
            'price' => 0,
            'created_at' => now()->subDays(10),
        ]);

        $arUrl = route('frontend.products.show', ['locale' => 'ar', 'slug' => $alternative->slug_ar]);
        $enUrl = route('frontend.products.show', ['locale' => 'en', 'slug' => $alternative->slug_en]);

        $arResponse = $this->get('/ar/about')->assertOk();
        $arResponse->assertSee($arUrl, false)
            ->assertSee('منتج بديل حقيقي')
            ->assertDontSee('منتج الرئيسية المميز')
            ->assertDontSee('أحدث منتج الرئيسية')
            ->assertDontSee('0.00')
            ->assertSee(asset('images/placeholder-fabric.webp'), false);

        $enResponse = $this->get('/en/about')->assertOk();
        $enResponse->assertSee($enUrl, false)
            ->assertSee('Real Alternative Product')
            ->assertDontSee('Featured Home Product')
            ->assertDontSee('Latest Home Product');
    }

    public function test_can_upload_and_manage_sultan_portrait_via_livewire(): void
    {
        $this->actingAs($this->admin);

        // Create Our Story section
        $storySection = PageSection::create([
            'page_id' => $this->aboutPage->id,
            'section_key' => 'about_story_test',
            'type' => PageSection::TYPE_OUR_STORY,
            'title_ar' => 'قصة المعلم سلطان',
            'title_en' => 'The Sultan Story',
            'subtitle_ar' => 'أصالة وريادة في عالم الأقمشة',
            'subtitle_en' => 'Heritage & Leadership in Fine Fabrics',
            'content_ar' => 'تاريخ طويل من انتقاء أنفس المنسوجات.',
            'content_en' => 'A long legacy of selecting the finest textiles.',
            'configuration' => [
                'sultan_quote_ar' => 'الأناقة تبدأ من ملمس الخيط.',
                'sultan_quote_en' => 'Elegance begins at the weave.',
                'history_year' => '1998',
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $file = UploadedFile::fake()->image('sultan_portrait.jpg', 600, 800);

        // Upload portrait via PageEdit
        Livewire::test(PageEdit::class, ['page' => $this->aboutPage])
            ->call('editSection', $storySection->id)
            ->set('sectionImageSource', 'local')
            ->set('sectionImageFile', $file)
            ->set('sectionAltAr', 'بورتريه المعلم سلطان مؤسس الدار')
            ->set('sectionAltEn', 'Portrait of Founder Sultan')
            ->call('saveSection')
            ->assertHasNoErrors();

        $storySection->refresh();
        $this->assertNotNull($storySection->primaryImage);
        $this->assertSame('local', $storySection->primaryImage->source);
        $this->assertSame('بورتريه المعلم سلطان مؤسس الدار', $storySection->primaryImage->alt_text_ar);
        $this->assertSame('Portrait of Founder Sultan', $storySection->primaryImage->alt_text_en);
        Storage::disk('public')->assertExists($storySection->primaryImage->path);

        // Remove image
        Livewire::test(PageEdit::class, ['page' => $this->aboutPage])
            ->call('editSection', $storySection->id)
            ->call('removeSectionImage')
            ->call('saveSection')
            ->assertHasNoErrors();

        $storySection->refresh();
        $this->assertNull($storySection->primaryImage);
    }

    public function test_counters_section_preserves_verified_metrics(): void
    {
        $this->actingAs($this->admin);

        $counterSection = PageSection::create([
            'page_id' => $this->aboutPage->id,
            'section_key' => 'about_counters_test',
            'type' => PageSection::TYPE_COUNTER,
            'title_ar' => 'أرقام تعكس مكانتنا وريادتنا',
            'title_en' => 'Metrics Reflecting Our Distinction',
            'configuration' => [
                'items' => [
                    ['number' => '25+', 'label_ar' => 'سنة من الخبرة العريقة', 'label_en' => 'Years Heritage', 'icon' => '🏛️'],
                    ['number' => '500+', 'label_ar' => 'طاقة قماش ملكي حصري', 'label_en' => 'Exclusive Weaves', 'icon' => '🧵'],
                    ['number' => '10,000+', 'label_ar' => 'عميل نخبة واستشارات VIP', 'label_en' => 'VIP Clients', 'icon' => '👔'],
                    ['number' => '100%', 'label_ar' => 'خامات وألياف طبيعية موثقة', 'label_en' => 'Pure Natural Fibers', 'icon' => '🌱'],
                ],
            ],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get('/ar/about');
        $response->assertStatus(200);
        $response->assertSee('25+');
        $response->assertSee('500+');
        $response->assertSee('10,000+');
        $response->assertSee('100%');
        $response->assertSee('سنة من الخبرة العريقة');
    }

    public function test_craftsmanship_section_can_be_created_and_rendered(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(PageEdit::class, ['page' => $this->aboutPage])
            ->call('openAddSectionModal', PageSection::TYPE_CRAFTSMANSHIP)
            ->set('sectionKey', 'craftsmanship_test')
            ->set('sectionTitleAr', 'حرفية النسيج وجودة الخامات')
            ->set('sectionTitleEn', 'Textile Craftsmanship & Quality')
            ->set('sectionConfig.quote_ar', 'الجودة في سلطان الأقمشة ملمس حقيقي.')
            ->call('saveSection')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('page_sections', [
            'page_id' => $this->aboutPage->id,
            'type' => PageSection::TYPE_CRAFTSMANSHIP,
            'section_key' => 'craftsmanship_test',
            'title_ar' => 'حرفية النسيج وجودة الخامات',
        ]);

        $response = $this->get('/ar/about');
        $response->assertStatus(200);
        $response->assertSee('حرفية النسيج وجودة الخامات');
    }
}
