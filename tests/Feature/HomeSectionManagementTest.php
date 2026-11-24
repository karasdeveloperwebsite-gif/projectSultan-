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
}
