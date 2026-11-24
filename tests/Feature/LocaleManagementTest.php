<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\LocalizationService;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->customer = User::factory()->create(['role' => 'customer']);
    }

    public function test_switching_to_arabic_sets_session_and_app_locale(): void
    {
        $response = $this->get('/locale/ar');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'ar');

        // Verify that subsequent request applies Arabic locale and RTL
        $pageResponse = $this->withSession(['locale' => 'ar'])->get('/admin/login');
        $pageResponse->assertStatus(200);
        $this->assertSame('ar', app()->getLocale());
        $this->assertSame('rtl', current_direction());
        $this->assertTrue(is_rtl());
        $this->assertFalse(is_ltr());
    }

    public function test_switching_to_english_sets_session_and_app_locale(): void
    {
        $response = $this->get('/locale/en');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');

        // Verify that subsequent request applies English locale and LTR
        $pageResponse = $this->withSession(['locale' => 'en'])->get('/admin/login');
        $pageResponse->assertStatus(200);
        $this->assertSame('en', app()->getLocale());
        $this->assertSame('ltr', current_direction());
        $this->assertTrue(is_ltr());
        $this->assertFalse(is_rtl());
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        // 1. Attempt to switch to an unsupported language
        $response = $this->withSession(['locale' => 'ar'])->get('/locale/fr');

        $response->assertRedirect();
        $response->assertSessionHas('error');
        // Session should not be changed to 'fr'
        $this->assertNotSame('fr', session('locale'));

        // 2. Tampered session with invalid locale is neutralized by middleware
        $pageResponse = $this->withSession(['locale' => 'invalid_code'])->get('/admin/login');
        $pageResponse->assertStatus(200);
        $this->assertContains(app()->getLocale(), LocalizationService::SUPPORTED_LOCALES);
    }

    public function test_default_locale_from_project_settings(): void
    {
        $settingService = app(SettingService::class);

        // Configure default_locale as 'en' in settings
        $settingService->set('default_locale', 'en', 'general', 'string');

        // Send request without session locale
        $this->flushSession();
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $this->assertSame('en', app()->getLocale());

        // Change default_locale to 'ar' in settings
        $settingService->set('default_locale', 'ar', 'general', 'string');
        $this->flushSession();
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $this->assertSame('ar', app()->getLocale());
    }

    public function test_page_direction_and_language_attributes_rendered_in_views(): void
    {
        // Arabic request rendering
        $arabicResponse = $this->withSession(['locale' => 'ar'])->get('/admin/login');
        $arabicResponse->assertStatus(200);
        $arabicResponse->assertSee('lang="ar"', false);
        $arabicResponse->assertSee('dir="rtl"', false);

        // English request rendering
        $englishResponse = $this->withSession(['locale' => 'en'])->get('/admin/login');
        $englishResponse->assertStatus(200);
        $englishResponse->assertSee('lang="en"', false);
        $englishResponse->assertSee('dir="ltr"', false);
    }

    public function test_locale_switch_does_not_affect_admin_security(): void
    {
        // 1. Guest in Arabic and English is redirected to login
        $this->withSession(['locale' => 'ar'])->get('/admin')->assertRedirect('/admin/login');
        $this->withSession(['locale' => 'en'])->get('/admin')->assertRedirect('/admin/login');

        // 2. Customer in Arabic and English is denied with 403
        $this->actingAs($this->customer)
            ->withSession(['locale' => 'ar'])
            ->get('/admin')
            ->assertStatus(403);

        $this->actingAs($this->customer)
            ->withSession(['locale' => 'en'])
            ->get('/admin')
            ->assertStatus(403);

        // 3. Admin in Arabic and English can access dashboard
        $this->actingAs($this->admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin')
            ->assertStatus(200);

        $this->actingAs($this->admin)
            ->withSession(['locale' => 'en'])
            ->get('/admin')
            ->assertStatus(200);
    }

    public function test_translation_files_contain_bilingual_content(): void
    {
        // Common translations
        $this->assertSame('العربية', __('common.arabic', [], 'ar'));
        $this->assertSame('English', __('common.english', [], 'en'));
        $this->assertSame('rtl', __('common.direction', [], 'ar'));
        $this->assertSame('ltr', __('common.direction', [], 'en'));

        // Admin translations
        $this->assertSame('لوحة التحكم', __('admin.dashboard', [], 'ar'));
        $this->assertSame('Dashboard', __('admin.dashboard', [], 'en'));

        // Frontend translations
        $this->assertSame('استكشف المنتجات', __('frontend.explore_catalog', [], 'ar'));
        $this->assertSame('Explore Catalog', __('frontend.explore_catalog', [], 'en'));
    }

    public function test_localized_slug_helpers_for_models(): void
    {
        $category = Category::factory()->create([
            'slug_ar' => 'صالونات-ملكية',
            'slug_en' => 'royal-salons',
        ]);

        $this->assertSame('صالونات-ملكية', localized_slug($category, 'ar'));
        $this->assertSame('royal-salons', localized_slug($category, 'en'));

        $page = Page::factory()->create([
            'slug_ar' => 'من-نحن',
            'slug_en' => 'about-us',
        ]);

        $this->assertSame('من-نحن', localized_slug($page, 'ar'));
        $this->assertSame('about-us', localized_slug($page, 'en'));
    }

    public function test_admin_dashboard_renders_arabic_ui_when_locale_is_ar(): void
    {
        $response = $this->actingAs($this->admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('dir="rtl"', false);
        $response->assertSee('lang="ar"', false);
        $response->assertSee('لوحة التحكم');
        $response->assertSee('الكتالوج والمنتجات');
        $response->assertSee('التصنيفات');
        $response->assertSee('المنتجات');
        $response->assertSee('المسؤول');
        $response->assertSee('English'); // Switcher button offers opposite language
    }

    public function test_admin_dashboard_renders_english_ui_when_locale_is_en(): void
    {
        $response = $this->actingAs($this->admin)
            ->withSession(['locale' => 'en'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('dir="ltr"', false);
        $response->assertSee('lang="en"', false);
        $response->assertSee('Dashboard');
        $response->assertSee('Catalog');
        $response->assertSee('Categories');
        $response->assertSee('Products');
        $response->assertSee('Admin');
        $response->assertSee('العربية'); // Switcher button offers opposite language
    }

    public function test_admin_submodules_render_in_arabic(): void
    {
        $modules = [
            '/admin/categories' => 'التصنيفات',
            '/admin/categories/create' => 'إنشاء تصنيف جديد',
            '/admin/products' => 'المنتجات',
            '/admin/products/create' => 'إنشاء منتج قماش جديد',
            '/admin/collections' => 'المجموعات',
            '/admin/collections/create' => 'إنشاء مجموعة جديدة',
            '/admin/sliders' => 'الشرائح الإعلانية',
            '/admin/sliders/create' => 'إنشاء شريحة رئيسية جديدة',
            '/admin/gallery' => 'معرض الصور',
            '/admin/gallery/create' => 'إضافة صورة للمعرض',
            '/admin/pages' => 'الصفحات الثابتة',
            '/admin/pages/create' => 'إنشاء صفحة جديدة',
            '/admin/inquiries' => 'استفسارات العملاء',
            '/admin/settings' => 'إعدادات الموقع',
            '/admin/sections' => 'أقسام الرئيسية',
        ];

        foreach ($modules as $uri => $expectedArabicText) {
            $response = $this->actingAs($this->admin)
                ->withSession(['locale' => 'ar'])
                ->get($uri);

            $response->assertStatus(200);
            $response->assertSee('dir="rtl"', false);
            $response->assertSee($expectedArabicText);
        }
    }
}
