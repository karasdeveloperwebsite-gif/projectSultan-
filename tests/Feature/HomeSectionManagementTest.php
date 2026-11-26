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
            ->call('delete');

        $this->assertDatabaseMissing('home_sections', ['id' => $section->id]);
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
}
