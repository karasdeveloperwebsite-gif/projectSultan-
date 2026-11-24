<?php

namespace Tests\Feature;

use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Categories\CategoryCreate;
use App\Livewire\Admin\Categories\CategoryEdit;
use App\Livewire\Admin\Categories\CategoryIndex;
use App\Livewire\Admin\Collections\CollectionCreate;
use App\Livewire\Admin\Collections\CollectionEdit;
use App\Livewire\Admin\Collections\CollectionIndex;
use App\Livewire\Admin\Gallery\GalleryCreate;
use App\Livewire\Admin\Gallery\GalleryEdit;
use App\Livewire\Admin\Gallery\GalleryIndex;
use App\Livewire\Admin\Pages\PageCreate;
use App\Livewire\Admin\Pages\PageEdit;
use App\Livewire\Admin\Pages\PageIndex;
use App\Livewire\Admin\Products\ProductCreate;
use App\Livewire\Admin\Products\ProductEdit;
use App\Livewire\Admin\Products\ProductIndex;
use App\Livewire\Admin\Settings\SettingsManager;
use App\Livewire\Admin\Sliders\SliderCreate;
use App\Livewire\Admin\Sliders\SliderEdit;
use App\Livewire\Admin\Sliders\SliderIndex;
use App\Models\Category;
use App\Models\Collection;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@sultanfabrics.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSeeLivewire(Login::class);
    }

    public function test_admin_can_authenticate_via_livewire(): void
    {
        Livewire::test(Login::class)
            ->set('email', 'admin@sultanfabrics.com')
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect(route('admin.dashboard', absolute: false));

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_authenticated_admin_can_access_dashboard_and_modules(): void
    {
        $this->actingAs($this->admin);

        $routes = [
            '/admin',
            '/admin/categories',
            '/admin/categories/create',
            '/admin/products',
            '/admin/products/create',
            '/admin/collections',
            '/admin/collections/create',
            '/admin/sliders',
            '/admin/sliders/create',
            '/admin/gallery',
            '/admin/gallery/create',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/inquiries',
            '/admin/settings',
            '/admin/sections',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_category_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CategoryCreate::class)
            ->set('form.name_en', 'Silk Velvets')
            ->set('form.name_ar', 'مخمل حريري')
            ->set('form.slug_en', 'silk-velvets')
            ->set('form.slug_ar', 'silk-velvets-ar')
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/velvet.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.categories'));

        $this->assertDatabaseHas('categories', [
            'slug_en' => 'silk-velvets',
            'name_ar' => 'مخمل حريري',
        ]);

        $category = Category::where('slug_en', 'silk-velvets')->first();

        // Edit page
        Livewire::test(CategoryEdit::class, ['category' => $category])
            ->set('form.name_en', 'Silk Velvets Premium')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.categories'));

        $this->assertEquals('Silk Velvets Premium', $category->fresh()->name_en);

        // Test toggle active on index
        Livewire::test(CategoryIndex::class)
            ->call('toggleActive', $category->id);

        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_product_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $cat = Category::create([
            'name_ar' => 'أقمشة كشمير',
            'name_en' => 'Cashmere',
            'slug_ar' => 'cashmere-ar',
            'slug_en' => 'cashmere',
        ]);

        Livewire::test(ProductCreate::class)
            ->set('form.category_id', $cat->id)
            ->set('form.name_en', 'Pure Mongolian Cashmere')
            ->set('form.name_ar', 'كشمير منغولي نقي')
            ->set('form.slug_en', 'pure-mongolian-cashmere')
            ->set('form.slug_ar', 'pure-mongolian-cashmere-ar')
            ->set('form.sku', 'CSH-MNG-001')
            ->set('form.price', 3500.00)
            ->set('form.status', 'published')
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/cashmere.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('products', [
            'sku' => 'CSH-MNG-001',
            'status' => 'published',
        ]);

        $product = Product::where('sku', 'CSH-MNG-001')->first();

        // Edit page
        Livewire::test(ProductEdit::class, ['product' => $product])
            ->set('form.price', 3800.00)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));

        $this->assertEquals(3800.00, (float) $product->fresh()->price);
    }

    public function test_settings_manager_saves_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Textiles')
            ->set('site_name_ar', 'سلطان المنسوجات')
            ->set('whatsapp_number', '201234567890')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals('Sultan Textiles', Setting::get('site_name', null, 'en'));
        $this->assertEquals('سلطان المنسوجات', Setting::get('site_name', null, 'ar'));
        $this->assertEquals('201234567890', Setting::get('whatsapp_number'));
    }

    public function test_slider_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(SliderCreate::class)
            ->set('form.title_en', 'Luxury Winter Silk Collection')
            ->set('form.title_ar', 'تشكيلة الحرير الشتوي الفاخر')
            ->set('form.subtitle_en', 'Finest Egyptian Weaves')
            ->set('form.subtitle_ar', 'أرقى المنسوجات المصرية')
            ->set('form.button_text_en', 'Explore Now')
            ->set('form.button_text_ar', 'استكشف الآن')
            ->set('form.button_url', '/collections/winter')
            ->set('form.is_active', true)
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/slider.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $slider = Slider::where('title_en', 'Luxury Winter Silk Collection')->first();
        $this->assertNotNull($slider);
        $this->assertEquals('تشكيلة الحرير الشتوي الفاخر', $slider->title_ar);
        $this->assertEquals('https://example.com/slider.jpg', $slider->primaryImage?->external_url);

        // Edit via dedicated Edit page
        Livewire::test(SliderEdit::class, ['slider' => $slider])
            ->set('form.title_en', 'Updated Winter Silk Collection')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.sliders'));

        $this->assertEquals('Updated Winter Silk Collection', $slider->fresh()->title_en);
    }

    public function test_gallery_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(GalleryCreate::class)
            ->set('form.title_en', 'Grand Atelier Display')
            ->set('form.title_ar', 'معرض المشغل الرئيسي')
            ->set('form.description_en', 'Showcasing authentic Egyptian embroidery.')
            ->set('form.description_ar', 'استعراض التطريز المصري الأصيل.')
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/gallery.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $item = GalleryItem::where('title_en', 'Grand Atelier Display')->first();
        $this->assertNotNull($item);
        $this->assertEquals('معرض المشغل الرئيسي', $item->title_ar);

        // Edit via dedicated Edit page
        Livewire::test(GalleryEdit::class, ['galleryItem' => $item])
            ->set('form.title_en', 'Grand Atelier Display - Updated')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $this->assertEquals('Grand Atelier Display - Updated', $item->fresh()->title_en);

        // Toggle active on index
        Livewire::test(GalleryIndex::class)
            ->call('toggleActive', $item->id);

        $this->assertFalse($item->fresh()->is_active);
    }

    public function test_page_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(PageCreate::class)
            ->set('form.title_en', 'About Sultan Heritage')
            ->set('form.title_ar', 'عن تراث السلطان')
            ->set('form.slug_en', 'about-sultan-heritage')
            ->set('form.slug_ar', 'about-sultan-heritage-ar')
            ->set('form.content_en', 'Three decades of mastery in premium textiles.')
            ->set('form.content_ar', 'ثلاثة عقود من الريادة في أرقى الأقمشة.')
            ->set('form.status', 'published')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.pages'));

        $page = Page::where('slug_en', 'about-sultan-heritage')->first();
        $this->assertNotNull($page);
        $this->assertEquals('عن تراث السلطان', $page->title_ar);

        // Update via dedicated edit page
        Livewire::test(PageEdit::class, ['page' => $page])
            ->set('form.title_en', 'About The Sultan Heritage - Updated')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.pages'));

        $this->assertEquals('About The Sultan Heritage - Updated', $page->fresh()->title_en);
    }

    public function test_collection_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CollectionCreate::class)
            ->set('form.name_en', 'Imperial Silk Collection')
            ->set('form.name_ar', 'مجموعة الحرير الإمبراطوري')
            ->set('form.status', 'published')
            ->set('form.is_featured', true)
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/imperial-silk.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.collections'));

        $collection = Collection::where('slug_en', 'imperial-silk-collection')->first();
        $this->assertNotNull($collection);
        $this->assertEquals('مجموعة الحرير الإمبراطوري', $collection->name_ar);
        $this->assertEquals('https://example.com/imperial-silk.jpg', $collection->primaryImage?->external_url);

        // Edit via dedicated edit page
        Livewire::test(CollectionEdit::class, ['collection' => $collection])
            ->set('form.name_en', 'Imperial Silk Collection - Updated')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.collections'));

        $this->assertEquals('Imperial Silk Collection - Updated', $collection->fresh()->name_en);
    }

    public function test_page_slug_uniqueness_validation_on_create_and_update(): void
    {
        $this->actingAs($this->admin);

        $existingPage = Page::create([
            'title_en' => 'Privacy Policy',
            'title_ar' => 'سياسة الخصوصية',
            'slug_en' => 'privacy-policy',
            'slug_ar' => 'privacy-policy-ar',
            'status' => 'published',
        ]);

        // Attempt to create another page with same slug should fail validation
        Livewire::test(PageCreate::class)
            ->set('form.title_en', 'Another Policy')
            ->set('form.title_ar', 'سياسة أخرى')
            ->set('form.slug_en', 'privacy-policy')
            ->set('form.slug_ar', 'privacy-policy-ar')
            ->call('save')
            ->assertHasErrors(['form.slug_en', 'form.slug_ar']);

        // Updating existing page with its own slug should succeed
        Livewire::test(PageEdit::class, ['page' => $existingPage])
            ->set('form.content_en', 'Updated privacy details.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.pages'));
    }
}
