<?php

namespace Tests\Feature;

use App\Livewire\Admin\Sliders\SliderCreate;
use App\Livewire\Admin\Sliders\SliderEdit;
use App\Livewire\Admin\Sliders\SliderIndex;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SliderManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_slider_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        // 1. Create slider via dedicated page
        Livewire::test(SliderCreate::class)
            ->set('form.title_en', 'Summer Sale 2026')
            ->set('form.title_ar', 'عروض الصيف 2026')
            ->set('form.subtitle_en', 'Up to 50% off')
            ->set('form.subtitle_ar', 'خصم حتى 50%')
            ->set('form.button_text_en', 'Shop Now')
            ->set('form.button_text_ar', 'تسوق الآن')
            ->set('form.button_url', '/collections/summer')
            ->set('form.sort_order', 1)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $this->assertDatabaseHas('sliders', [
            'title_en' => 'Summer Sale 2026',
            'title_ar' => 'عروض الصيف 2026',
            'button_url' => '/collections/summer',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $slider = Slider::where('title_en', 'Summer Sale 2026')->firstOrFail();

        // 2. Update slider via dedicated edit page
        Livewire::test(SliderEdit::class, ['slider' => $slider])
            ->set('form.title_en', 'Mega Summer Sale')
            ->set('form.sort_order', 5)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $this->assertDatabaseHas('sliders', [
            'id' => $slider->id,
            'title_en' => 'Mega Summer Sale',
            'sort_order' => 5,
        ]);

        // 3. Delete slider on index
        Livewire::test(SliderIndex::class)
            ->call('deleteSlider', $slider->id);

        $this->assertDatabaseMissing('sliders', [
            'id' => $slider->id,
        ]);
    }

    public function test_slider_active_status_toggle(): void
    {
        $this->actingAs($this->admin);

        $slider = Slider::factory()->create(['is_active' => true]);

        Livewire::test(SliderIndex::class)
            ->call('toggleActive', $slider->id);

        $this->assertFalse($slider->fresh()->is_active);

        Livewire::test(SliderIndex::class)
            ->call('toggleActive', $slider->id);

        $this->assertTrue($slider->fresh()->is_active);
    }

    public function test_slider_scheduling_and_scopes(): void
    {
        // Active without dates -> should be in active()
        $alwaysActive = Slider::factory()->create([
            'is_active' => true,
            'starts_at' => null,
            'ends_at' => null,
            'sort_order' => 10,
        ]);

        // Active and currently within scheduled dates
        $currentScheduled = Slider::factory()->create([
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'sort_order' => 0,
        ]);

        // Future scheduled -> should NOT be in active()
        $futureSlider = Slider::factory()->create([
            'is_active' => true,
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(5),
            'sort_order' => 5,
        ]);

        // Past scheduled -> should NOT be in active()
        $pastSlider = Slider::factory()->create([
            'is_active' => true,
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDay(),
            'sort_order' => 6,
        ]);

        // Inactive slider
        $disabledSlider = Slider::factory()->create([
            'is_active' => false,
            'starts_at' => null,
            'ends_at' => null,
            'sort_order' => 1,
        ]);

        $activeSliders = Slider::current()->get();

        $this->assertTrue($activeSliders->contains($alwaysActive));
        $this->assertTrue($activeSliders->contains($currentScheduled));
        $this->assertFalse($activeSliders->contains($futureSlider));
        $this->assertFalse($activeSliders->contains($pastSlider));
        $this->assertFalse($activeSliders->contains($disabledSlider));

        // Test ordering scope
        $orderedIds = Slider::ordered()->pluck('id')->toArray();
        $this->assertSame($currentScheduled->id, $orderedIds[0]); // sort_order 0 is first
    }

    public function test_slider_media_upload_and_external_url(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // 1. Create slider with uploaded local image
        $file = UploadedFile::fake()->image('hero_banner.jpg', 1920, 800);

        Livewire::test(SliderCreate::class)
            ->set('form.title_en', 'Hero Slider with Local Image')
            ->set('form.image_source', 'local')
            ->set('form.image_file', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $localSlider = Slider::where('title_en', 'Hero Slider with Local Image')->firstOrFail();
        $media = $localSlider->primaryImage;
        $this->assertNotNull($media);
        $this->assertSame('local', $media->source);
        $this->assertTrue($media->is_primary);
        Storage::disk('public')->assertExists($media->file_path);

        // 2. Create slider with external image URL
        Livewire::test(SliderCreate::class)
            ->set('form.title_en', 'Hero Slider with External Image')
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://images.unsplash.com/photo-banner-sample.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $externalSlider = Slider::where('title_en', 'Hero Slider with External Image')->firstOrFail();
        $extMedia = $externalSlider->primaryImage;
        $this->assertNotNull($extMedia);
        $this->assertSame('external', $extMedia->source);
        $this->assertSame('https://images.unsplash.com/photo-banner-sample.jpg', $extMedia->external_url);
    }
}
