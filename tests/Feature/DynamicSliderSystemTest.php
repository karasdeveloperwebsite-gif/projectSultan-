<?php

namespace Tests\Feature;

use App\Livewire\Admin\Sliders\SliderCreate;
use App\Livewire\Admin\Sliders\SliderEdit;
use App\Livewire\Admin\Sliders\SliderIndex;
use App\Livewire\Frontend\DynamicSlider;
use App\Models\Page;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DynamicSliderSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_create_sliders_assigned_to_home_and_about(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // Create slider for Home
        Livewire::test(SliderCreate::class)
            ->set('form.page_key', Slider::PAGE_HOME)
            ->set('form.title_en', 'Home Royal Showcase')
            ->set('form.title_ar', 'عرض الرئيسية الملكي')
            ->set('form.description_en', 'Finest weaves for the home page.')
            ->set('form.description_ar', 'أفخر المنسوجات للصفحة الرئيسية.')
            ->set('form.button_text_en', 'Shop Home')
            ->set('form.button_text_ar', 'تسوق الآن')
            ->set('form.button_url', '/en/products')
            ->set('form.sort_order', 1)
            ->set('form.is_active', true)
            ->set('form.image_source', 'local')
            ->set('form.image_file', UploadedFile::fake()->image('home-slide.jpg', 1600, 900))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        // Create slider for About
        Livewire::test(SliderCreate::class)
            ->set('form.page_key', Slider::PAGE_ABOUT)
            ->set('form.title_en', 'About Heritage Banner')
            ->set('form.title_ar', 'بانر أصالة سلطان')
            ->set('form.description_en', 'Decades of textile craftsmanship.')
            ->set('form.description_ar', 'عقود من حرفية النسيج.')
            ->set('form.sort_order', 1)
            ->set('form.is_active', true)
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/about-banner.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $this->assertDatabaseHas('sliders', [
            'page_key' => 'home',
            'title_en' => 'Home Royal Showcase',
            'description_en' => 'Finest weaves for the home page.',
        ]);

        $this->assertDatabaseHas('sliders', [
            'page_key' => 'about',
            'title_en' => 'About Heritage Banner',
            'description_en' => 'Decades of textile craftsmanship.',
        ]);
    }

    public function test_invalid_target_page_is_rejected_by_validation(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(SliderCreate::class)
            ->set('form.page_key', 'non_existent_page_key')
            ->set('form.title_en', 'Invalid Page Slide')
            ->call('save')
            ->assertHasErrors(['form.page_key']);
    }

    public function test_each_frontend_page_displays_only_its_assigned_sliders(): void
    {
        $pages = [
            Slider::PAGE_HOME => ['url' => '/en', 'title_en' => 'Home Only Slide', 'title_ar' => 'شريحة الرئيسية فقط'],
            Slider::PAGE_ABOUT => ['url' => '/en/about', 'title_en' => 'About Only Slide', 'title_ar' => 'شريحة من نحن فقط'],
            Slider::PAGE_COLLECTIONS => ['url' => '/en/collections', 'title_en' => 'Collections Only Slide', 'title_ar' => 'شريحة المجموعات فقط'],
            Slider::PAGE_CATEGORIES => ['url' => '/en/categories', 'title_en' => 'Categories Only Slide', 'title_ar' => 'شريحة التصنيفات فقط'],
            Slider::PAGE_CONTACT => ['url' => '/en/contact', 'title_en' => 'Contact Only Slide', 'title_ar' => 'شريحة التواصل فقط'],
            Slider::PAGE_GALLERY => ['url' => '/en/gallery', 'title_en' => 'Gallery Only Slide', 'title_ar' => 'شريحة المعرض فقط'],
        ];

        foreach ($pages as $key => $meta) {
            Slider::factory()->create([
                'page_key' => $key,
                'title_en' => $meta['title_en'],
                'title_ar' => $meta['title_ar'],
                'is_active' => true,
                'sort_order' => 1,
            ]);
        }

        foreach ($pages as $currentKey => $meta) {
            $response = $this->get($meta['url']);
            $response->assertStatus(200);
            $response->assertSee($meta['title_en']);

            foreach ($pages as $otherKey => $otherMeta) {
                if ($otherKey !== $currentKey) {
                    $response->assertDontSee($otherMeta['title_en']);
                }
            }
        }
    }

    public function test_multiple_sliders_on_same_page_render_in_sort_order(): void
    {
        Slider::factory()->create([
            'page_key' => Slider::PAGE_COLLECTIONS,
            'title_en' => 'Second Collections Slide',
            'is_active' => true,
            'sort_order' => 20,
        ]);

        Slider::factory()->create([
            'page_key' => Slider::PAGE_COLLECTIONS,
            'title_en' => 'First Collections Slide',
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $response = $this->get('/en/collections');
        $response->assertStatus(200);
        $response->assertSeeInOrder([
            'First Collections Slide',
            'Second Collections Slide',
        ]);
    }

    public function test_deactivated_slider_disappears_from_frontend(): void
    {
        $this->actingAs($this->admin);

        $slider = Slider::factory()->create([
            'page_key' => Slider::PAGE_CONTACT,
            'title_en' => 'Active Contact Promo',
            'is_active' => true,
        ]);

        $this->get('/en/contact')->assertStatus(200)->assertSee('Active Contact Promo');

        Livewire::test(SliderIndex::class)
            ->call('toggleActive', $slider->id);

        $this->assertFalse($slider->fresh()->is_active);
        $this->get('/en/contact')->assertStatus(200)->assertDontSee('Active Contact Promo');
    }

    public function test_slider_reordering_updates_frontend_order(): void
    {
        $this->actingAs($this->admin);

        $slideA = Slider::factory()->create([
            'page_key' => Slider::PAGE_GALLERY,
            'title_en' => 'Gallery Slide Alpha',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $slideB = Slider::factory()->create([
            'page_key' => Slider::PAGE_GALLERY,
            'title_en' => 'Gallery Slide Beta',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Livewire::test(SliderIndex::class)
            ->call('moveUp', $slideB->id)
            ->assertSee(__('admin.slider_order_updated'));

        $this->assertLessThan($slideA->fresh()->sort_order, $slideB->fresh()->sort_order);

        $this->get('/en/gallery')
            ->assertStatus(200)
            ->assertSeeInOrder(['Gallery Slide Beta', 'Gallery Slide Alpha']);
    }

    public function test_admin_can_filter_sliders_by_page_and_status_and_edit_delete(): void
    {
        $this->actingAs($this->admin);

        $homeActive = Slider::factory()->create([
            'page_key' => Slider::PAGE_HOME,
            'title_en' => 'Filter Home Active',
            'is_active' => true,
        ]);

        $aboutInactive = Slider::factory()->create([
            'page_key' => Slider::PAGE_ABOUT,
            'title_en' => 'Filter About Inactive',
            'is_active' => false,
        ]);

        // Filter by page
        Livewire::test(SliderIndex::class)
            ->set('filterPage', Slider::PAGE_ABOUT)
            ->assertSee('Filter About Inactive')
            ->assertDontSee('Filter Home Active');

        // Filter by status
        Livewire::test(SliderIndex::class)
            ->set('filterStatus', 'active')
            ->assertSee('Filter Home Active')
            ->assertDontSee('Filter About Inactive');

        // Edit target page & content
        Livewire::test(SliderEdit::class, ['slider' => $aboutInactive])
            ->set('form.page_key', Slider::PAGE_CATEGORIES)
            ->set('form.title_en', 'Moved To Categories')
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $this->assertDatabaseHas('sliders', [
            'id' => $aboutInactive->id,
            'page_key' => Slider::PAGE_CATEGORIES,
            'title_en' => 'Moved To Categories',
            'is_active' => 1,
        ]);

        // Delete slider
        Livewire::test(SliderIndex::class)
            ->call('deleteSlider', $homeActive->id)
            ->assertSee(__('admin.slider_deleted'));

        $this->assertDatabaseMissing('sliders', ['id' => $homeActive->id]);
    }

    public function test_arabic_and_english_content_with_rtl_and_ltr_rendering(): void
    {
        Slider::factory()->create([
            'page_key' => Slider::PAGE_ABOUT,
            'title_ar' => 'إرث سلطان الأقمشة',
            'title_en' => 'Sultan Textile Heritage',
            'description_ar' => 'وصف عربي دقيق للخامات الفاخرة.',
            'description_en' => 'Precise English description of luxury fabrics.',
            'button_text_ar' => 'اكتشف قصتنا',
            'button_text_en' => 'Explore Our Story',
            'button_url' => '/about',
            'is_active' => true,
        ]);

        $arResponse = $this->get('/ar/about');
        $arResponse->assertStatus(200);
        $arResponse->assertSee('dir="rtl"', false);
        $arResponse->assertSee('إرث سلطان الأقمشة');
        $arResponse->assertSee('وصف عربي دقيق للخامات الفاخرة.');
        $arResponse->assertSee('اكتشف قصتنا');
        $arResponse->assertDontSee('Sultan Textile Heritage');

        $enResponse = $this->get('/en/about');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('dir="ltr"', false);
        $enResponse->assertSee('Sultan Textile Heritage');
        $enResponse->assertSee('Precise English description of luxury fabrics.');
        $enResponse->assertSee('Explore Our Story');
        $enResponse->assertDontSee('إرث سلطان الأقمشة');
    }

    public function test_custom_cms_page_supports_assigned_dynamic_sliders(): void
    {
        $this->actingAs($this->admin);

        $customPage = Page::factory()->create([
            'title_ar' => 'دليل الأقمشة المخصص',
            'title_en' => 'Custom Fabric Guide',
            'slug_ar' => 'custom-guide-ar',
            'slug_en' => 'custom-guide-en',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $pageKey = Slider::resolvePageKey($customPage);

        Livewire::test(SliderCreate::class)
            ->set('form.page_key', $pageKey)
            ->set('form.title_en', 'Custom CMS Page Slide')
            ->set('form.title_ar', 'سلايدر الصفحة المخصصة')
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/en/pages/custom-guide-en')
            ->assertStatus(200)
            ->assertSee('Custom CMS Page Slide');

        // Must not leak onto other pages
        $this->get('/en/about')
            ->assertStatus(200)
            ->assertDontSee('Custom CMS Page Slide');
    }

    public function test_dynamic_slider_handles_empty_collection_gracefully(): void
    {
        Livewire::test(DynamicSlider::class, ['pageKey' => Slider::PAGE_CONTACT, 'variant' => 'page'])
            ->assertDontSee('<section');

        $this->get('/en/contact')->assertStatus(200);
    }
}
