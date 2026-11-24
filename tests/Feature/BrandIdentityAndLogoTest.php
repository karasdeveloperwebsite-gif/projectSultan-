<?php

namespace Tests\Feature;

use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Settings\SettingsManager;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class BrandIdentityAndLogoTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@sultanfabrics.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
    }

    public function test_logo_url_returns_null_when_not_set(): void
    {
        $settingService = app(SettingService::class);
        $settingService->set('site_logo', '', 'branding', 'string');

        $this->assertNull($settingService->getLogoUrl());
        $this->assertNull(Setting::logoUrl());
    }

    public function test_logo_url_resolves_external_urls(): void
    {
        $settingService = app(SettingService::class);
        $settingService->set('site_logo', 'https://cdn.example.com/sultan-logo.png', 'branding', 'string');

        $this->assertEquals('https://cdn.example.com/sultan-logo.png', $settingService->getLogoUrl());
        $this->assertEquals('https://cdn.example.com/sultan-logo.png', Setting::logoUrl());
    }

    public function test_logo_url_resolves_local_storage_paths(): void
    {
        $settingService = app(SettingService::class);
        $settingService->set('site_logo', 'logos/sultan-emblem.webp', 'branding', 'string');

        $expectedUrl = asset('storage/logos/sultan-emblem.webp');
        $this->assertEquals($expectedUrl, $settingService->getLogoUrl());
        $this->assertEquals($expectedUrl, Setting::logoUrl());
    }

    public function test_admin_can_upload_and_save_brand_logo_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $fakeLogo = UploadedFile::fake()->image('sultan_official_logo.png', 300, 100);

        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Fabrics')
            ->set('site_name_ar', 'سلطان الأقمشة')
            ->set('whatsapp_number', '201000000000')
            ->set('logo_file', $fakeLogo)
            ->call('save')
            ->assertHasNoErrors();

        $savedPath = Setting::get('site_logo');
        $this->assertNotEmpty($savedPath);
        $this->assertStringStartsWith('logos/', $savedPath);

        Storage::disk('public')->assertExists($savedPath);
        $this->assertEquals(asset('storage/' . $savedPath), Setting::logoUrl());
    }

    public function test_admin_can_replace_existing_logo_and_cleans_up_old_file(): void
    {
        $this->actingAs($this->admin);

        // Upload first logo
        $firstLogo = UploadedFile::fake()->image('first_logo.png', 300, 100);
        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Fabrics')
            ->set('site_name_ar', 'سلطان الأقمشة')
            ->set('whatsapp_number', '201000000000')
            ->set('logo_file', $firstLogo)
            ->call('save')
            ->assertHasNoErrors();

        $firstPath = Setting::get('site_logo');
        Storage::disk('public')->assertExists($firstPath);

        // Replace with second logo
        $secondLogo = UploadedFile::fake()->image('second_logo.webp', 300, 100);
        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Fabrics')
            ->set('site_name_ar', 'سلطان الأقمشة')
            ->set('whatsapp_number', '201000000000')
            ->set('logo_file', $secondLogo)
            ->call('save')
            ->assertHasNoErrors();

        $secondPath = Setting::get('site_logo');
        $this->assertNotEquals($firstPath, $secondPath);

        // Second exists, first is removed
        Storage::disk('public')->assertExists($secondPath);
        Storage::disk('public')->assertMissing($firstPath);
    }

    public function test_admin_can_remove_current_logo(): void
    {
        $this->actingAs($this->admin);

        // Upload logo first
        $logo = UploadedFile::fake()->image('brand_logo.png', 300, 100);
        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Fabrics')
            ->set('site_name_ar', 'سلطان الأقمشة')
            ->set('whatsapp_number', '201000000000')
            ->set('logo_file', $logo)
            ->call('save')
            ->assertHasNoErrors();

        $path = Setting::get('site_logo');
        Storage::disk('public')->assertExists($path);

        // Now remove it
        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Fabrics')
            ->set('site_name_ar', 'سلطان الأقمشة')
            ->set('whatsapp_number', '201000000000')
            ->call('removeLogo')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEmpty(Setting::get('site_logo'));
        $this->assertNull(Setting::logoUrl());
        Storage::disk('public')->assertMissing($path);
    }

    public function test_unsafe_svg_with_script_is_rejected(): void
    {
        $this->actingAs($this->admin);

        $svgContent = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert("xss")</script></svg>';
        $unsafeFile = UploadedFile::fake()->createWithContent('malicious.svg', $svgContent);

        Livewire::test(SettingsManager::class)
            ->set('site_name_en', 'Sultan Fabrics')
            ->set('site_name_ar', 'سلطان الأقمشة')
            ->set('whatsapp_number', '201000000000')
            ->set('logo_file', $unsafeFile)
            ->call('save')
            ->assertHasErrors(['logo_file']);
    }

    public function test_public_showroom_renders_successfully_with_brand_identity(): void
    {
        $response = $this->get('/showroom');
        $response->assertStatus(200);
        $response->assertSee('سلطان الأقمشة');
        $response->assertSee('Warm Textile Elegance');
    }

    public function test_login_page_renders_with_brand_logo_or_fallback(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSeeLivewire(Login::class);
    }

    public function test_admin_dashboard_renders_with_dynamic_brand_logo_area(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Admin');
    }
}
