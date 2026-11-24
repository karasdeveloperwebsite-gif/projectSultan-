<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendRoutingAndLayoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Root URL '/' redirects guests with HTTP 302 to default localized home (/ar).
     */
    public function test_root_redirects_guest_to_arabic_home(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/ar');
    }

    /**
     * Root URL '/' redirects authenticated admin to admin dashboard.
     */
    public function test_root_redirects_authenticated_admin_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/');

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Arabic frontend homepage renders 200 with lang="ar" and dir="rtl".
     */
    public function test_arabic_homepage_renders_with_rtl(): void
    {
        $response = $this->get('/ar');

        $response->assertStatus(200);
        $response->assertSee('lang="ar"', false);
        $response->assertSee('dir="rtl"', false);
        $response->assertSee('الرئيسية');
        $response->assertSee('English');
    }

    /**
     * English frontend homepage renders 200 with lang="en" and dir="ltr".
     */
    public function test_english_homepage_renders_with_ltr(): void
    {
        $response = $this->get('/en');

        $response->assertStatus(200);
        $response->assertSee('lang="en"', false);
        $response->assertSee('dir="ltr"', false);
        $response->assertSee('Home');
        $response->assertSee('العربية');
    }

    /**
     * Unsupported / invalid locales return HTTP 404 response.
     */
    public function test_invalid_locales_return_404(): void
    {
        $this->get('/fr')->assertStatus(404);
        $this->get('/de')->assertStatus(404);
        $this->get('/es/products')->assertStatus(404);
        $this->get('/invalid-locale')->assertStatus(404);
    }

    /**
     * All public named routes respond successfully in Arabic.
     */
    public function test_all_arabic_public_routes_respond_with_200(): void
    {
        $routes = [
            'frontend.home' => '/ar',
            'frontend.about' => '/ar/about',
            'frontend.contact' => '/ar/contact',
            'frontend.products.index' => '/ar/products',
            'frontend.categories.index' => '/ar/categories',
            'frontend.collections.index' => '/ar/collections',
            'frontend.gallery.index' => '/ar/gallery',
        ];

        foreach ($routes as $name => $path) {
            $this->assertEquals(url($path), route($name, ['locale' => 'ar']));

            $response = $this->get($path);
            $response->assertStatus(200);
            $response->assertSee('lang="ar"', false);
            $response->assertSee('dir="rtl"', false);
        }
    }

    /**
     * All public named routes respond successfully in English.
     */
    public function test_all_english_public_routes_respond_with_200(): void
    {
        $routes = [
            'frontend.home' => '/en',
            'frontend.about' => '/en/about',
            'frontend.contact' => '/en/contact',
            'frontend.products.index' => '/en/products',
            'frontend.categories.index' => '/en/categories',
            'frontend.collections.index' => '/en/collections',
            'frontend.gallery.index' => '/en/gallery',
        ];

        foreach ($routes as $name => $path) {
            $this->assertEquals(url($path), route($name, ['locale' => 'en']));

            $response = $this->get($path);
            $response->assertStatus(200);
            $response->assertSee('lang="en"', false);
            $response->assertSee('dir="ltr"', false);
        }
    }

    /**
     * SEO metadata, canonical tag, and hreflang alternate links are present in layout.
     */
    public function test_seo_metadata_and_hreflang_tags_are_present(): void
    {
        $response = $this->get('/ar');

        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('hreflang="ar"', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertSee('hreflang="x-default"', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<meta property="og:locale" content="ar_SA"', false);
    }

    /**
     * English page has correct English og:locale.
     */
    public function test_english_page_has_en_us_og_locale(): void
    {
        $response = $this->get('/en');

        $response->assertStatus(200);
        $response->assertSee('<meta property="og:locale" content="en_US"', false);
    }

    /**
     * Alternate URL switching preserves the corresponding localized path.
     */
    public function test_alternate_url_switching_preserves_path(): void
    {
        $this->get('/ar/products');
        $altEn = alternate_url('en');
        $this->assertStringContainsString('/en/products', $altEn);

        $this->get('/en/about');
        $altAr = alternate_url('ar');
        $this->assertStringContainsString('/ar/about', $altAr);
    }

    /**
     * Admin dashboard routes and login authentication remain 100% operational and intact.
     */
    public function test_admin_routes_and_auth_remain_unaffected(): void
    {
        // Login page renders
        $this->get('/admin/login')->assertStatus(200);
        $this->get('/login')->assertRedirect(route('login'));

        // Unauthenticated access to admin redirects to login
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/products')->assertRedirect(route('login'));

        // Authenticated admin can access dashboard
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/products')->assertStatus(200);
    }
}
