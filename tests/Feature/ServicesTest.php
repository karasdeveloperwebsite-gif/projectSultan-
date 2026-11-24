<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Services\SettingService;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ServicesTest extends TestCase
{
    use RefreshDatabase;

    protected SettingService $settingService;
    protected WhatsAppService $whatsAppService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->settingService = app(SettingService::class);
        $this->whatsAppService = app(WhatsAppService::class);
    }

    /**
     * Test SettingService reading, writing, and typed resolution.
     */
    public function test_setting_service_basic_and_typed_operations(): void
    {
        // String
        $this->settingService->set('site_email', 'info@thesultan.com');
        $this->assertTrue($this->settingService->has('site_email'));
        $this->assertEquals('info@thesultan.com', $this->settingService->get('site_email'));
        $this->assertEquals('info@thesultan.com', $this->settingService->getString('site_email'));

        // Boolean
        $this->settingService->set('maintenance_mode', true, 'system', 'boolean');
        $this->assertTrue($this->settingService->getBool('maintenance_mode'));
        $this->assertFalse($this->settingService->getBool('non_existent_key', false));

        // Integer
        $this->settingService->set('items_per_page', 24, 'display', 'integer');
        $this->assertEquals(24, $this->settingService->getInt('items_per_page'));

        // Default fallback
        $this->assertEquals('default_val', $this->settingService->get('unknown_key', 'default_val'));
    }

    /**
     * Test multilingual setting resolution and locale fallback.
     */
    public function test_setting_service_multilingual_resolution(): void
    {
        $this->settingService->set('brand_name', [
            'ar' => 'سلطان المنسوجات الفاخرة',
            'en' => 'The Sultan Luxury Textiles',
        ], 'general', 'json');

        // Explicit locale
        $this->assertEquals('سلطان المنسوجات الفاخرة', $this->settingService->get('brand_name', null, 'ar'));
        $this->assertEquals('The Sultan Luxury Textiles', $this->settingService->get('brand_name', null, 'en'));

        // App locale matching
        app()->setLocale('ar');
        $this->assertEquals('سلطان المنسوجات الفاخرة', $this->settingService->get('brand_name'));

        app()->setLocale('en');
        $this->assertEquals('The Sultan Luxury Textiles', $this->settingService->get('brand_name'));

        // Fallback for missing third locale
        $this->assertEquals('سلطان المنسوجات الفاخرة', $this->settingService->get('brand_name', null, 'fr'));
    }

    /**
     * Test settings update invalidates cache.
     */
    public function test_setting_service_cache_invalidation(): void
    {
        $this->settingService->set('cache_test_key', 'initial_value');

        // Warm up the cache
        $this->assertEquals('initial_value', $this->settingService->get('cache_test_key'));
        $this->assertTrue(Cache::has(SettingService::CACHE_KEY));

        // Update value
        $this->settingService->set('cache_test_key', 'updated_value');

        // Cache must return the updated value
        $this->assertEquals('updated_value', $this->settingService->get('cache_test_key'));

        // Deleting setting also invalidates
        $this->settingService->forget('cache_test_key');
        $this->assertNull($this->settingService->get('cache_test_key'));
    }

    /**
     * Test Setting model static methods delegate seamlessly to SettingService.
     */
    public function test_setting_model_delegates_to_setting_service(): void
    {
        Setting::set('delegated_key', 'delegated_value');
        $this->assertEquals('delegated_value', Setting::get('delegated_key'));
        $this->assertEquals('delegated_value', $this->settingService->get('delegated_key'));
    }

    /**
     * Test WhatsAppService phone number sanitization and validation.
     */
    public function test_whatsapp_phone_sanitization(): void
    {
        // Valid formatted numbers
        $this->assertEquals('201000000000', $this->whatsAppService->sanitizePhoneNumber('+20 100 000 0000'));
        $this->assertEquals('201000000000', $this->whatsAppService->sanitizePhoneNumber('00201000000000'));
        $this->assertEquals('201000000000', $this->whatsAppService->sanitizePhoneNumber('+20-100-000-0000'));
        $this->assertEquals('966500000000', $this->whatsAppService->sanitizePhoneNumber('00966 50 000 0000'));

        // Invalid numbers
        $this->assertNull($this->whatsAppService->sanitizePhoneNumber(''));
        $this->assertNull($this->whatsAppService->sanitizePhoneNumber(null));
        $this->assertNull($this->whatsAppService->sanitizePhoneNumber('abc'));
        $this->assertNull($this->whatsAppService->sanitizePhoneNumber('123')); // too short (< 7 digits)
        $this->assertNull($this->whatsAppService->sanitizePhoneNumber('12345678901234567890')); // too long (> 16 digits)
    }

    /**
     * Test WhatsAppService returns null when no valid number is configured in Settings.
     */
    public function test_whatsapp_returns_null_when_number_is_missing_or_invalid(): void
    {
        $this->settingService->set('whatsapp_number', '');
        $this->assertFalse($this->whatsAppService->hasValidConfiguredNumber());

        $category = Category::create([
            'name_ar' => 'تصنيف',
            'name_en' => 'Category',
            'slug_ar' => 'cat-ar',
            'slug_en' => 'cat-en',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name_ar' => 'حرير',
            'name_en' => 'Silk',
            'slug_ar' => 'silk-ar',
            'slug_en' => 'silk-en',
        ]);

        $this->assertNull($this->whatsAppService->productInquiry($product));
        $this->assertNull($this->whatsAppService->generalInquiryUrl());
        $this->assertNull($this->whatsAppService->chatUrl());
    }

    /**
     * Test WhatsApp message generation and URL encoding for product WITH SKU in Arabic and English.
     */
    public function test_whatsapp_product_inquiry_with_sku(): void
    {
        $this->settingService->set('whatsapp_number', '201012345678');

        $category = Category::create([
            'name_ar' => 'أقمشة صوف',
            'name_en' => 'Wool Fabrics',
            'slug_ar' => 'wool-ar',
            'slug_en' => 'wool-en',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name_ar' => 'قماش صوف كشميري',
            'name_en' => 'Cashmere Wool Fabric',
            'slug_ar' => 'cashmere-wool-ar',
            'slug_en' => 'cashmere-wool',
            'sku' => 'WOOL-CASH-001',
        ]);

        // Arabic Inquiry
        $arabicUrl = $this->whatsAppService->productInquiry($product, 'ar');
        $this->assertNotNull($arabicUrl);
        $this->assertStringStartsWith('https://wa.me/201012345678?text=', $arabicUrl);

        $expectedArabicText = "مرحباً، أود الاستفسار عن المنتج: قماش صوف كشميري (كود: WOOL-CASH-001).";
        $this->assertStringContainsString(rawurlencode($expectedArabicText), $arabicUrl);

        // English Inquiry
        $englishUrl = $this->whatsAppService->productInquiry($product, 'en');
        $this->assertNotNull($englishUrl);
        $this->assertStringStartsWith('https://wa.me/201012345678?text=', $englishUrl);

        $expectedEnglishText = "Hello, I would like to inquire about the product: Cashmere Wool Fabric (SKU: WOOL-CASH-001).";
        $this->assertStringContainsString(rawurlencode($expectedEnglishText), $englishUrl);
    }

    /**
     * Test WhatsApp message generation for product WITHOUT SKU.
     */
    public function test_whatsapp_product_inquiry_without_sku(): void
    {
        $this->settingService->set('whatsapp_number', '201012345678');

        $category = Category::create([
            'name_ar' => 'أقمشة قطنية',
            'name_en' => 'Cotton Fabrics',
            'slug_ar' => 'cotton-ar',
            'slug_en' => 'cotton-en',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name_ar' => 'قطن مصري ممتاز',
            'name_en' => 'Premium Egyptian Cotton',
            'slug_ar' => 'premium-cotton-ar',
            'slug_en' => 'premium-cotton',
            'sku' => null,
        ]);

        $arabicUrl = $this->whatsAppService->productInquiry($product, 'ar');
        $expectedArabicText = "مرحباً، أود الاستفسار عن المنتج: قطن مصري ممتاز.";
        $this->assertStringContainsString(rawurlencode($expectedArabicText), $arabicUrl);
        $this->assertStringNotContainsString('كود:', urldecode($arabicUrl));

        $englishUrl = $this->whatsAppService->productInquiry($product, 'en');
        $expectedEnglishText = "Hello, I would like to inquire about the product: Premium Egyptian Cotton.";
        $this->assertStringContainsString(rawurlencode($expectedEnglishText), $englishUrl);
        $this->assertStringNotContainsString('SKU:', urldecode($englishUrl));
    }

    /**
     * Test WhatsApp general inquiry and reply URLs.
     */
    public function test_whatsapp_general_inquiry_and_reply_url(): void
    {
        $this->settingService->set('whatsapp_number', '+20 109 876 5432');
        $this->settingService->set('site_name', ['ar' => 'سلطان الأقمشة', 'en' => 'Sultan Fabrics'], 'general', 'json');

        // General Inquiry in Arabic
        $generalAr = $this->whatsAppService->generalInquiryUrl('ar');
        $this->assertNotNull($generalAr);
        $this->assertStringStartsWith('https://wa.me/201098765432?text=', $generalAr);
        $this->assertStringContainsString(rawurlencode('مرحباً، أود الاستفسار عن منتجات وخدمات سلطان الأقمشة.'), $generalAr);

        // General Inquiry in English
        $generalEn = $this->whatsAppService->generalInquiryUrl('en');
        $this->assertNotNull($generalEn);
        $this->assertStringContainsString(rawurlencode('Hello, I would like to inquire about Sultan Fabrics products and services.'), $generalEn);

        // Reply URL for customer inquiry
        $replyUrl = $this->whatsAppService->replyUrl('+20 111 222 3333', 'شكراً لتواصلك معنا');
        $this->assertEquals('https://wa.me/201112223333?text=' . rawurlencode('شكراً لتواصلك معنا'), $replyUrl);
    }

    /**
     * Test Product model WhatsApp helpers integration.
     */
    public function test_product_model_whatsapp_helper_methods(): void
    {
        $this->settingService->set('whatsapp_number', '201055555555');

        $category = Category::create([
            'name_ar' => 'حرير',
            'name_en' => 'Silk',
            'slug_ar' => 'silk-test-ar',
            'slug_en' => 'silk-test-en',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name_ar' => 'حرير دمشقي',
            'name_en' => 'Damascus Silk',
            'slug_ar' => 'damascus-silk-ar',
            'slug_en' => 'damascus-silk',
            'sku' => 'SILK-DAM-99',
        ]);

        $url = $product->whatsAppUrl('en');
        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/201055555555?text=', $url);

        // Test property accessor
        $this->assertNotNull($product->whatsapp_url);
    }
}
