<?php

namespace Tests\Feature;

use App\Livewire\Admin\Pages\PageEdit;
use App\Livewire\Admin\Pages\PageIndex;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PageSectionBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_can_add_section_to_page(): void
    {
        $this->actingAs($this->admin);

        $page = Page::factory()->create([
            'title_ar' => 'من نحن',
            'title_en' => 'About Us',
            'slug_ar' => 'من-نحن',
            'slug_en' => 'about-us',
        ]);

        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('openAddSectionModal', PageSection::TYPE_INTRODUCTION)
            ->set('sectionKey', 'about_intro_test')
            ->set('sectionTitleAr', 'مقدمة عن سلطان الأقمشة')
            ->set('sectionTitleEn', 'The Sultan Fabrics Intro')
            ->set('sectionSubtitleAr', 'أصالة وريادة')
            ->set('sectionSubtitleEn', 'Heritage & Leadership')
            ->set('sectionContentAr', 'نحن متخصصون في استيراد أفخر أنواع الأقمشة العالمية.')
            ->set('sectionContentEn', 'We specialize in importing the finest global luxury fabrics.')
            ->call('saveSection')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('page_sections', [
            'page_id' => $page->id,
            'section_key' => 'about_intro_test',
            'type' => PageSection::TYPE_INTRODUCTION,
            'title_ar' => 'مقدمة عن سلطان الأقمشة',
            'title_en' => 'The Sultan Fabrics Intro',
        ]);

        $this->assertSame(1, $page->sections()->count());
    }

    public function test_can_edit_and_toggle_section(): void
    {
        $this->actingAs($this->admin);

        $page = Page::factory()->create();
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'metrics_sec',
            'type' => PageSection::TYPE_COUNTER,
            'title_ar' => 'أرقام النجاح',
            'title_en' => 'Our Metrics',
            'configuration' => ['items' => []],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Toggle Active
        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('toggleSectionActive', $section->id);

        $this->assertFalse($section->fresh()->is_active);

        // Edit Section
        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('editSection', $section->id)
            ->set('sectionTitleAr', 'إحصائيات سلطان الأقمشة المحدثة')
            ->call('saveSection')
            ->assertHasNoErrors();

        $this->assertSame('إحصائيات سلطان الأقمشة المحدثة', $section->fresh()->title_ar);
    }

    public function test_can_reorder_sections(): void
    {
        $this->actingAs($this->admin);

        $page = Page::factory()->create();
        $sec1 = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'sec_1',
            'type' => PageSection::TYPE_INTRODUCTION,
            'title_ar' => 'قسم 1',
            'title_en' => 'Section 1',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $sec2 = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'sec_2',
            'type' => PageSection::TYPE_COUNTER,
            'title_ar' => 'قسم 2',
            'title_en' => 'Section 2',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Move sec1 down
        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('moveSectionDown', $sec1->id);

        $this->assertSame(2, $sec1->fresh()->sort_order);
        $this->assertSame(1, $sec2->fresh()->sort_order);

        // Move sec1 up
        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('moveSectionUp', $sec1->id);

        $this->assertSame(1, $sec1->fresh()->sort_order);
        $this->assertSame(2, $sec2->fresh()->sort_order);
    }

    public function test_can_delete_section(): void
    {
        $this->actingAs($this->admin);

        $page = Page::factory()->create();
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'to_delete',
            'type' => PageSection::TYPE_CTA,
            'title_ar' => 'للحذف',
            'title_en' => 'To Delete',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('confirmDeleteSection', $section->id)
            ->call('deleteSection');

        $this->assertDatabaseMissing('page_sections', [
            'id' => $section->id,
        ]);
    }

    public function test_system_page_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin);

        $aboutPage = Page::factory()->create([
            'system_key' => Page::SYSTEM_ABOUT,
            'title_ar' => 'من نحن',
            'title_en' => 'About Us',
        ]);

        $this->assertTrue($aboutPage->isSystemPage());
        $this->assertFalse($aboutPage->canBeDeleted());

        Livewire::test(PageIndex::class)
            ->call('deletePage', $aboutPage->id);

        $this->assertDatabaseHas('pages', [
            'id' => $aboutPage->id,
        ]);
    }

    public function test_frontend_renders_dynamic_sections_on_page(): void
    {
        $page = Page::factory()->create([
            'title_ar' => 'دليل الأقمشة',
            'title_en' => 'Fabric Guide',
            'slug_ar' => 'دليل-الأقمشة',
            'slug_en' => 'fabric-guide',
            'status' => 'published',
            'published_at' => now(),
        ]);

        PageSection::create([
            'page_id' => $page->id,
            'section_key' => 'guide_counter',
            'type' => PageSection::TYPE_COUNTER,
            'title_ar' => 'أرقام الدليل الشامل',
            'title_en' => 'Comprehensive Guide Stats',
            'configuration' => [
                'items' => [
                    ['number' => '500+', 'label_ar' => 'توليفة نسيج معتمدة', 'label_en' => 'Approved Blends', 'icon' => '🧵'],
                ],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/ar/pages/دليل-الأقمشة');
        $response->assertStatus(200);
        $response->assertSee('أرقام الدليل الشامل');
        $response->assertSee('500+');
        $response->assertSee('توليفة نسيج معتمدة');
    }
}
