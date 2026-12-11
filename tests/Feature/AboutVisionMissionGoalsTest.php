<?php

namespace Tests\Feature;

use App\Livewire\Admin\Pages\PageEdit;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AboutVisionMissionGoalsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_manage_vision_mission_values_and_goals_and_render_on_about_page(): void
    {
        $page = Page::create([
            'system_key' => Page::SYSTEM_ABOUT,
            'title_ar' => 'عن سلطان الأقمشة',
            'title_en' => 'About Sultan Fabrics',
            'slug_ar' => 'about-us-ar',
            'slug_en' => 'about-us',
            'status' => 'published',
        ]);

        $section = $page->sections()->create([
            'section_key' => 'about_vision_test',
            'type' => PageSection::TYPE_VISION_MISSION,
            'title_ar' => 'الرؤية والرسالة والقيم والأهداف',
            'title_en' => 'Vision, Mission, Values & Goals',
            'is_active' => true,
            'sort_order' => 1,
            'configuration' => [],
        ]);

        $this->actingAs($this->admin);

        Livewire::test(PageEdit::class, ['page' => $page])
            ->call('editSection', $section->id)
            ->set('sectionConfig.vision_active', true)
            ->set('sectionConfig.vision_title_ar', 'رؤيتنا الملكية')
            ->set('sectionConfig.vision_title_en', 'Our Royal Vision')
            ->set('sectionConfig.vision_ar', 'وصف الرؤية العربية الديناميكية')
            ->set('sectionConfig.vision_en', 'Dynamic English Vision Description')
            ->set('sectionConfig.mission_active', true)
            ->set('sectionConfig.mission_title_ar', 'رسالتنا السامية')
            ->set('sectionConfig.mission_title_en', 'Our Noble Mission')
            ->set('sectionConfig.mission_ar', 'وصف الرسالة العربية الديناميكية')
            ->set('sectionConfig.mission_en', 'Dynamic English Mission Description')
            ->call('addVisionValue')
            ->set('sectionConfig.values.0.title_ar', 'قيمة أولى')
            ->set('sectionConfig.values.0.title_en', 'First Value')
            ->set('sectionConfig.values.0.desc_ar', 'وصف القيمة الأولى')
            ->set('sectionConfig.values.0.desc_en', 'First value description')
            ->set('sectionConfig.values.0.is_active', true)
            ->call('addVisionValue')
            ->set('sectionConfig.values.1.title_ar', 'قيمة معطلة')
            ->set('sectionConfig.values.1.title_en', 'Disabled Value')
            ->set('sectionConfig.values.1.is_active', false)
            ->call('addVisionGoal')
            ->set('sectionConfig.goals.0.title_ar', 'هدف استراتيجي')
            ->set('sectionConfig.goals.0.title_en', 'Strategic Goal')
            ->set('sectionConfig.goals.0.desc_ar', 'وصف الهدف')
            ->set('sectionConfig.goals.0.desc_en', 'Goal description')
            ->set('sectionConfig.goals.0.image_url', 'https://example.test/goal-image.jpg')
            ->set('sectionConfig.goals.0.is_active', true)
            ->call('saveSection')
            ->assertHasNoErrors();

        $arResponse = $this->get('/ar/about');
        $arResponse->assertStatus(200);
        $arResponse->assertSee('رؤيتنا الملكية');
        $arResponse->assertSee('وصف الرؤية العربية الديناميكية');
        $arResponse->assertSee('رسالتنا السامية');
        $arResponse->assertSee('قيمة أولى');
        $arResponse->assertSee('هدف استراتيجي');
        $arResponse->assertSee('grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3', false);
        $arResponse->assertSee('object-contain', false);
        $arResponse->assertSee('https://example.test/goal-image.jpg');
        $arResponse->assertDontSee('قيمة معطلة');

        $enResponse = $this->get('/en/about');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('Our Royal Vision');
        $enResponse->assertSee('Dynamic English Vision Description');
        $enResponse->assertSee('Our Noble Mission');
        $enResponse->assertSee('First Value');
        $enResponse->assertSee('Strategic Goal');
        $enResponse->assertSee('https://example.test/goal-image.jpg');
        $enResponse->assertDontSee('Disabled Value');
    }

    public function test_inactive_vision_mission_section_hides_gracefully(): void
    {
        $page = Page::create([
            'system_key' => Page::SYSTEM_ABOUT,
            'title_ar' => 'عن سلطان الأقمشة',
            'title_en' => 'About Sultan Fabrics',
            'slug_ar' => 'about-us-ar',
            'slug_en' => 'about-us',
            'status' => 'published',
        ]);

        $page->sections()->create([
            'section_key' => 'about_vision_empty',
            'type' => PageSection::TYPE_VISION_MISSION,
            'title_ar' => 'قسم فارغ مخفي',
            'title_en' => 'Hidden Empty Section',
            'is_active' => true,
            'sort_order' => 1,
            'configuration' => [
                'vision_active' => false,
                'mission_active' => false,
                'values' => [],
                'goals' => [],
            ],
        ]);

        $response = $this->get('/en/about');
        $response->assertStatus(200);
        $response->assertDontSee('Hidden Empty Section');
    }
}
