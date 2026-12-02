<?php

namespace Tests\Feature;

use App\Livewire\Admin\Sections\HomeSectionIndex;
use App\Models\HomeSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HomeSectionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_home_section_model_crud(): void
    {
        // 1. Create
        $section = HomeSection::create([
            'section_key' => 'featured_products',
            'title_ar' => 'منتجات مميزة',
            'title_en' => 'Featured Products',
            'configuration' => [
                'limit' => 8,
                'layout' => 'carousel',
                'show_prices' => true,
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->assertDatabaseHas('home_sections', [
            'section_key' => 'featured_products',
            'title_en' => 'Featured Products',
            'is_active' => 1,
            'sort_order' => 1,
        ]);

        // Configuration array cast check
        $this->assertIsArray($section->configuration);
        $this->assertSame(8, $section->configuration['limit']);
        $this->assertSame('carousel', $section->configuration['layout']);
        $this->assertTrue($section->configuration['show_prices']);

        // 2. Update
        $section->update([
            'title_en' => 'Spotlight Products',
            'configuration' => ['limit' => 12, 'layout' => 'grid'],
        ]);

        $section->refresh();
        $this->assertSame('Spotlight Products', $section->title_en);
        $this->assertSame(12, $section->configuration['limit']);
        $this->assertSame('grid', $section->configuration['layout']);

        // 3. Delete
        $sectionId = $section->id;
        $section->delete();

        $this->assertDatabaseMissing('home_sections', ['id' => $sectionId]);
    }

    public function test_home_section_toggle_active_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $section = HomeSection::factory()->active()->create();
        $this->assertTrue($section->is_active);

        Livewire::test(HomeSectionIndex::class)
            ->call('toggleActive', $section->id);

        $this->assertFalse($section->fresh()->is_active);

        Livewire::test(HomeSectionIndex::class)
            ->call('toggleActive', $section->id);

        $this->assertTrue($section->fresh()->is_active);
    }

    public function test_home_section_reordering_up_and_down(): void
    {
        $this->actingAs($this->admin);

        $section1 = HomeSection::factory()->create(['sort_order' => 10, 'section_key' => 'first']);
        $section2 = HomeSection::factory()->create(['sort_order' => 20, 'section_key' => 'second']);
        $section3 = HomeSection::factory()->create(['sort_order' => 30, 'section_key' => 'third']);

        // Move section2 Up (should swap sort_order with section1)
        Livewire::test(HomeSectionIndex::class)
            ->call('moveUp', $section2->id);

        $this->assertSame(20, $section1->fresh()->sort_order);
        $this->assertSame(10, $section2->fresh()->sort_order);

        // Move section2 Down (should swap back with section1)
        Livewire::test(HomeSectionIndex::class)
            ->call('moveDown', $section2->id);

        $this->assertSame(10, $section1->fresh()->sort_order);
        $this->assertSame(20, $section2->fresh()->sort_order);
    }

    public function test_home_section_scopes_active_and_ordered(): void
    {
        $s1 = HomeSection::factory()->create(['sort_order' => 50, 'is_active' => true]);
        $s2 = HomeSection::factory()->create(['sort_order' => 10, 'is_active' => false]);
        $s3 = HomeSection::factory()->create(['sort_order' => 20, 'is_active' => true]);

        // Active scope
        $activeIds = HomeSection::active()->pluck('id');
        $this->assertTrue($activeIds->contains($s1->id));
        $this->assertFalse($activeIds->contains($s2->id));
        $this->assertTrue($activeIds->contains($s3->id));

        // Ordered scope
        $orderedIds = HomeSection::ordered()->pluck('id')->toArray();
        $this->assertSame([$s2->id, $s3->id, $s1->id], $orderedIds);
    }

    public function test_home_section_localized_title_accessor(): void
    {
        $section = HomeSection::factory()->create([
            'title_ar' => 'الأقسام الرئيسية',
            'title_en' => 'Main Categories',
        ]);

        app()->setLocale('ar');
        $this->assertSame('الأقسام الرئيسية', $section->title);

        app()->setLocale('en');
        $this->assertSame('Main Categories', $section->title);
    }

    public function test_admin_can_view_homepage_sections_index(): void
    {
        $this->actingAs($this->admin);

        $section = HomeSection::factory()->create([
            'title_ar' => 'أقمشة الصيف الحصرية',
            'title_en' => 'Exclusive Summer Fabrics',
            'section_key' => 'summer_fabrics_exclusive',
        ]);

        $response = $this->get('/admin/sections');
        $response->assertStatus(200);
        $response->assertSee('أقمشة الصيف الحصرية');
        $response->assertSee('summer_fabrics_exclusive');
    }

    public function test_admin_can_create_section_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(HomeSectionIndex::class)
            ->call('openCreateModal')
            ->set('type', 'custom_content')
            ->set('section_key', 'vip_bespoke_banner')
            ->set('title_ar', 'خدمة التفصيل الملكي الخاص')
            ->set('title_en', 'Royal Bespoke Tailoring Service')
            ->set('subtitle_ar', 'نخبة من أمهر الخياطين')
            ->set('subtitle_en', 'Elite Master Tailors')
            ->set('content_ar', 'تفصيل فاخر يلائم أدق تفاصيل ذوقك الرفيع.')
            ->set('content_en', 'Luxury tailoring tailored to your exact taste.')
            ->set('button_text_ar', 'احجز استشارة')
            ->set('button_text_en', 'Book Consultation')
            ->set('button_url', '/contact')
            ->set('background_style', 'warm_sand')
            ->set('is_active', true)
            ->set('sort_order', 15)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('home_sections', [
            'section_key' => 'vip_bespoke_banner',
            'title_ar' => 'خدمة التفصيل الملكي الخاص',
            'title_en' => 'Royal Bespoke Tailoring Service',
            'is_active' => 1,
            'sort_order' => 15,
        ]);

        $created = HomeSection::where('section_key', 'vip_bespoke_banner')->first();
        $this->assertSame('warm_sand', $created->configuration['background_style']);
        $this->assertSame('custom_content', $created->configuration['type']);
    }

    public function test_admin_can_edit_section_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $section = HomeSection::factory()->create([
            'section_key' => 'seasonal_spotlight',
            'title_ar' => 'الأقمشة الموسمية',
            'title_en' => 'Seasonal Fabrics',
            'configuration' => [
                'type' => 'featured_products',
                'limit' => 4,
            ],
        ]);

        Livewire::test(HomeSectionIndex::class)
            ->call('openEditModal', $section->id)
            ->set('title_ar', 'أقمشة الموسم الفاخرة')
            ->set('title_en', 'Luxury Seasonal Fabrics')
            ->set('limit', 12)
            ->call('save')
            ->assertHasNoErrors();

        $section->refresh();
        $this->assertSame('أقمشة الموسم الفاخرة', $section->title_ar);
        $this->assertSame('Luxury Seasonal Fabrics', $section->title_en);
        $this->assertSame(12, $section->configuration['limit']);
    }

    public function test_admin_can_delete_section_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $section = HomeSection::factory()->create([
            'section_key' => 'to_be_deleted',
        ]);

        Livewire::test(HomeSectionIndex::class)
            ->call('confirmDelete', $section->id)
            ->assertSet('showDeleteModal', true)
            ->call('delete')
            ->assertSet('showDeleteModal', false)
            ->assertSee(__('admin.section_deleted'));

        $this->assertDatabaseMissing('home_sections', ['id' => $section->id]);
    }

    public function test_admin_cannot_delete_system_required_section(): void
    {
        $this->actingAs($this->admin);

        $protectedSection = HomeSection::factory()->create([
            'section_key' => 'hero_slider',
            'title_ar' => 'سلايدر الرئيسية',
            'title_en' => 'Hero Slider',
        ]);

        $this->assertTrue($protectedSection->isSystemRequired());
        $this->assertFalse($protectedSection->canBeDeleted());

        Livewire::test(HomeSectionIndex::class)
            ->call('confirmDelete', $protectedSection->id)
            ->assertSet('showDeleteModal', true)
            ->assertSet('deletingSectionProtected', true)
            ->call('delete')
            ->assertSet('showDeleteModal', false)
            ->assertSee(__('admin.system_section_cannot_be_deleted'));

        $this->assertDatabaseHas('home_sections', ['id' => $protectedSection->id]);
    }

    public function test_deleting_section_with_media_cleans_up_media_and_refreshes_table(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($this->admin);

        $section = HomeSection::factory()->create([
            'section_key' => 'deletable_media_section',
            'title_ar' => 'قسم للحذف مع وسائط',
            'title_en' => 'Deletable Media Section',
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->image('section-banner.jpg', 800, 600);
        $media = app(\App\Services\MediaService::class)->attachLocal($section, $file, true, 'صورة', 'Image', 'public', 'sections');

        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($media->path);

        Livewire::test(HomeSectionIndex::class)
            ->assertSee('Deletable Media Section')
            ->call('confirmDelete', $section->id)
            ->call('delete')
            ->assertDontSee('Deletable Media Section')
            ->assertSee(__('admin.section_deleted'));

        $this->assertDatabaseMissing('home_sections', ['id' => $section->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($media->path);
    }

    public function test_invalid_section_configuration_rejected(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(HomeSectionIndex::class)
            ->call('openCreateModal')
            ->set('title_ar', '')
            ->set('title_en', '')
            ->set('section_key', 'invalid key with spaces!')
            ->set('limit', 0)
            ->call('save')
            ->assertHasErrors(['title_ar', 'title_en', 'section_key', 'limit']);
    }

    public function test_public_homepage_renders_active_sections_in_order(): void
    {
        HomeSection::create([
            'section_key' => 'section_alpha',
            'title_ar' => 'القسم الأول — ألفا',
            'title_en' => 'Section Alpha',
            'configuration' => ['type' => 'custom_content', 'subtitle' => 'Alpha subtitle'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        HomeSection::create([
            'section_key' => 'section_beta',
            'title_ar' => 'القسم الثاني — بيتا',
            'title_en' => 'Section Beta',
            'configuration' => ['type' => 'custom_content', 'subtitle' => 'Beta subtitle'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertSee('القسم الأول — ألفا');
        $response->assertSee('القسم الثاني — بيتا');

        // Check order in rendered response
        $content = $response->getContent();
        $posAlpha = strpos($content, 'القسم الأول — ألفا');
        $posBeta = strpos($content, 'القسم الثاني — بيتا');
        $this->assertTrue($posAlpha < $posBeta);
    }

    public function test_inactive_section_is_not_rendered(): void
    {
        HomeSection::create([
            'section_key' => 'inactive_hidden_section',
            'title_ar' => 'قسم معطل ومخفي عن الزوار',
            'title_en' => 'Disabled Hidden Section',
            'configuration' => ['type' => 'custom_content'],
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertDontSee('قسم معطل ومخفي عن الزوار');
    }

    public function test_empty_section_with_no_content_is_not_rendered(): void
    {
        // A featured_products section with 0 published products in DB
        HomeSection::create([
            'section_key' => 'empty_products_section',
            'title_ar' => 'قسم منتجات فارغ',
            'title_en' => 'Empty Products Section',
            'configuration' => [
                'type' => 'featured_products',
                'limit' => 4,
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get('/ar');
        $response->assertStatus(200);
        // The section heading must NOT be rendered if there is no product content!
        $response->assertDontSee('قسم منتجات فارغ');
    }

    public function test_admin_can_upload_image_for_section_via_livewire(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($this->admin);

        $fakeFile = \Illuminate\Http\UploadedFile::fake()->image('editorial-packaging.webp', 1200, 800);

        Livewire::test(HomeSectionIndex::class)
            ->call('openCreateModal')
            ->set('type', 'custom_content')
            ->set('section_key', 'unboxing_experience')
            ->set('title_ar', 'تجربة فتح طلب لا تُنسى')
            ->set('title_en', 'An Unforgettable Unboxing Experience')
            ->set('content_ar', 'كل قطعة تطوى بعناية داخل علبة سوداء مطفية فاخرة.')
            ->set('content_en', 'Every piece is packed inside a luxurious matte black box.')
            ->set('image_source', 'local')
            ->set('image_file', $fakeFile)
            ->set('background_style', 'charcoal_dark')
            ->set('layout', 'split_right')
            ->call('save')
            ->assertHasNoErrors();

        $section = HomeSection::where('section_key', 'unboxing_experience')->first();
        $this->assertNotNull($section);
        $this->assertNotNull($section->primaryImage);
        $this->assertSame('local', $section->primaryImage->source);
        $this->assertNotEmpty($section->image_url);

        // Verify public frontend renders this section with unboxing content and no hardcoded density/weight cards
        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertSee('تجربة فتح طلب لا تُنسى');
        $response->assertSee('كل قطعة تطوى بعناية داخل علبة سوداء مطفية فاخرة.');
        $response->assertDontSee('DENSITY .01');
        $response->assertDontSee('كثافة الغزل');
    }

    public function test_admin_can_remove_section_image_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $section = HomeSection::factory()->create([
            'section_key' => 'section_with_removable_img',
            'configuration' => ['type' => 'custom_content'],
        ]);
        app(\App\Services\MediaService::class)->attachExternal($section, 'https://example.com/banner.jpg', true);

        $this->assertNotNull($section->fresh()->primaryImage);

        Livewire::test(HomeSectionIndex::class)
            ->call('openEditModal', $section->id)
            ->set('remove_image', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull($section->fresh()->primaryImage);
        $this->assertNull($section->fresh()->configuration['image_url'] ?? null);
    }

    public function test_admin_can_manage_why_us_section_and_cards(): void
    {
        $this->actingAs($this->admin);

        // 1. Create a Why Choose Us section with cards via Livewire
        $testCards = [
            [
                'id' => 'card_workshop',
                'title_ar' => 'عراقة النول والمشاغل الملكية',
                'title_en' => 'Generational Looms & Royal Atelier',
                'description_ar' => 'أقمشة منسوجة بأيدي نخبة الحرفيين العالميين.',
                'description_en' => 'Masterfully loomed textiles curated from generational ateliers.',
                'image_url' => 'https://example.com/workshop.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'id' => 'card_cashmere',
                'title_ar' => 'أصالة الخامات والقيمة الحقيقية',
                'title_en' => 'Authentic Pure Weaves & True Value',
                'description_ar' => 'خامات طبيعية 100% صوف وكشمير بأوزان مدروسة.',
                'description_en' => '100% authentic cashmere and virgin wools.',
                'image_url' => 'https://example.com/cashmere.jpg',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        Livewire::test(HomeSectionIndex::class)
            ->call('openCreateModal')
            ->set('type', 'why_us')
            ->set('section_key', 'test_why_us')
            ->set('title_ar', 'لماذا يختار النخبة سلطان الأقمشة؟')
            ->set('title_en', 'Why Connoisseurs Choose Sultan Fabrics?')
            ->set('cards', $testCards)
            ->call('save')
            ->assertHasNoErrors();

        $section = HomeSection::where('section_key', 'test_why_us')->first();
        $this->assertNotNull($section);
        $this->assertSame('why_us', $section->type);
        $this->assertCount(2, $section->configuration['cards']);

        // 2. Test reordering and deleting cards in edit mode
        Livewire::test(HomeSectionIndex::class)
            ->call('openEditModal', $section->id)
            ->call('moveCardDown', 0) // move workshop down
            ->call('deleteCard', 1) // delete one card
            ->call('save')
            ->assertHasNoErrors();

        $section->refresh();
        $this->assertCount(1, $section->configuration['cards']);

        // 3. Test public homepage rendering
        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertSee('لماذا يختار النخبة سلطان الأقمشة؟');
    }

    public function test_custom_content_section_image_upload_replacement_and_secondary_image(): void
    {
        $this->actingAs($this->admin);
        \Illuminate\Support\Facades\Storage::fake('public');

        $primaryFile = \Illuminate\Http\UploadedFile::fake()->image('custom_primary.jpg', 1200, 800);
        $secondaryFile = \Illuminate\Http\UploadedFile::fake()->image('custom_secondary.jpg', 600, 600);

        // 1. Create custom_content with primary & secondary upload
        Livewire::test(HomeSectionIndex::class)
            ->call('openCreateModal')
            ->set('type', 'custom_content')
            ->set('section_key', 'editorial_craft')
            ->set('title_ar', 'من القطن إلى أناقة السلطان')
            ->set('title_en', 'From Cotton to Sultan Elegance')
            ->set('content_ar', 'رحلة صناعة الجلابية تبدأ من اختيار أنفس الخامات.')
            ->set('content_en', 'The journey of bespoke luxury textiles.')
            ->set('badge_text_ar', 'حكاية الخامات • THE FABRIC EDIT')
            ->set('badge_text_en', 'THE FABRIC EDIT')
            ->set('image_source', 'local')
            ->set('image_file', $primaryFile)
            ->set('secondary_image_source', 'local')
            ->set('secondary_image_file', $secondaryFile)
            ->set('layout', 'editorial_split')
            ->call('save')
            ->assertHasNoErrors();

        $section = HomeSection::where('section_key', 'editorial_craft')->first();
        $this->assertNotNull($section);
        $this->assertNotNull($section->primaryImage);
        $this->assertSame(2, $section->media()->count());
        $this->assertNotNull($section->configuration['secondary_image_url'] ?? null);

        // 2. Edit without changing images: existing images are preserved
        Livewire::test(HomeSectionIndex::class)
            ->call('openEditModal', $section->id)
            ->set('title_ar', 'تراث أصيل وأناقة استثنائية')
            ->call('save')
            ->assertHasNoErrors();

        $section->refresh();
        $this->assertSame('تراث أصيل وأناقة استثنائية', $section->title_ar);
        $this->assertNotNull($section->primaryImage);
        $this->assertSame(2, $section->media()->count());

        // 3. Remove primary image
        Livewire::test(HomeSectionIndex::class)
            ->call('openEditModal', $section->id)
            ->set('remove_image', true)
            ->call('save')
            ->assertHasNoErrors();

        $section->refresh();
        $this->assertNull($section->primaryImage);

        // 4. Verify rendering on public homepage
        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertSee('تراث أصيل وأناقة استثنائية');
        $response->assertSee('حكاية الخامات • THE FABRIC EDIT');
    }
}
