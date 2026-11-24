<?php

namespace Tests\Feature;

use App\Livewire\Frontend\ContactForm;
use App\Models\Category;
use App\Models\Collection;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FrontendBrowsingAndContactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Categories index renders successfully in Arabic and English.
     */
    public function test_categories_index_renders_in_both_locales(): void
    {
        $category = Category::factory()->create([
            'name_ar' => 'أقمشة قطنية صيفية',
            'name_en' => 'Summer Cotton Fabrics',
            'is_active' => true,
        ]);

        $arResponse = $this->get('/ar/categories');
        $arResponse->assertStatus(200);
        $arResponse->assertSee($category->name_ar);

        $enResponse = $this->get('/en/categories');
        $enResponse->assertStatus(200);
        $enResponse->assertSee($category->name_en);
    }

    /**
     * Category show renders with localized slug and products.
     */
    public function test_category_show_renders_with_slug_and_products(): void
    {
        $category = Category::factory()->create([
            'name_ar' => 'أقمشة كشميري شتوية',
            'name_en' => 'Winter Cashmere Fabrics',
            'slug_ar' => 'winter-cashmere-ar',
            'slug_en' => 'winter-cashmere-en',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name_ar' => 'كشمير سوبر 160',
            'name_en' => 'Super 160 Cashmere',
            'status' => 'published',
        ]);

        $arResponse = $this->get('/ar/categories/winter-cashmere-ar');
        $arResponse->assertStatus(200);
        $arResponse->assertSee($category->name_ar);
        $arResponse->assertSee($product->name_ar);

        $enResponse = $this->get('/en/categories/winter-cashmere-en');
        $enResponse->assertStatus(200);
        $enResponse->assertSee($category->name_en);
        $enResponse->assertSee($product->name_en);
    }

    /**
     * Inactive category or nonexistent slug returns 404.
     */
    public function test_inactive_category_returns_404(): void
    {
        Category::factory()->create([
            'slug_ar' => 'hidden-cat-ar',
            'is_active' => false,
        ]);

        $this->get('/ar/categories/hidden-cat-ar')->assertStatus(404);
        $this->get('/ar/categories/non-existent-cat')->assertStatus(404);
    }

    /**
     * Collections index renders in both locales.
     */
    public function test_collections_index_renders_in_both_locales(): void
    {
        $collection = Collection::factory()->create([
            'name_ar' => 'تشكيلة صيف 2026 الملكية',
            'name_en' => 'Royal Summer 2026 Collection',
            'status' => 'published',
        ]);

        $arResponse = $this->get('/ar/collections');
        $arResponse->assertStatus(200);
        $arResponse->assertSee($collection->name_ar);

        $enResponse = $this->get('/en/collections');
        $enResponse->assertStatus(200);
        $enResponse->assertSee($collection->name_en);
    }

    /**
     * Collection show renders with localized slug and products.
     */
    public function test_collection_show_renders_with_slug_and_products(): void
    {
        $collection = Collection::factory()->create([
            'name_ar' => 'مجموعة الأعراس الفاخرة',
            'name_en' => 'Luxury Wedding Collection',
            'slug_ar' => 'wedding-fabrics-ar',
            'slug_en' => 'wedding-fabrics-en',
            'status' => 'published',
        ]);

        $product = Product::factory()->create([
            'name_ar' => 'قطن ملكي مذهب',
            'name_en' => 'Gilded Royal Cotton',
            'status' => 'published',
        ]);

        $collection->products()->attach($product->id);

        $arResponse = $this->get('/ar/collections/wedding-fabrics-ar');
        $arResponse->assertStatus(200);
        $arResponse->assertSee($collection->name_ar);
        $arResponse->assertSee($product->name_ar);

        $enResponse = $this->get('/en/collections/wedding-fabrics-en');
        $enResponse->assertStatus(200);
        $enResponse->assertSee($collection->name_en);
        $enResponse->assertSee($product->name_en);
    }

    /**
     * Draft collection returns 404.
     */
    public function test_draft_collection_returns_404(): void
    {
        Collection::factory()->create([
            'slug_ar' => 'draft-col-ar',
            'status' => 'draft',
        ]);

        $this->get('/ar/collections/draft-col-ar')->assertStatus(404);
    }

    /**
     * Static page show renders with localized slug and content.
     */
    public function test_page_show_renders_published_page(): void
    {
        $page = Page::factory()->create([
            'title_ar' => 'سياسة الضمان والاستبدال',
            'title_en' => 'Guarantee and Return Policy',
            'slug_ar' => 'guarantee-policy-ar',
            'slug_en' => 'guarantee-policy-en',
            'content_ar' => 'نضمن سلامة جميع الأقمشة وأصالتها.',
            'content_en' => 'We guarantee the authenticity of all our luxury fabrics.',
            'status' => 'published',
        ]);

        $arResponse = $this->get('/ar/pages/guarantee-policy-ar');
        $arResponse->assertStatus(200);
        $arResponse->assertSee($page->title_ar);
        $arResponse->assertSee('نضمن سلامة جميع الأقمشة');

        $enResponse = $this->get('/en/pages/guarantee-policy-en');
        $enResponse->assertStatus(200);
        $enResponse->assertSee($page->title_en);
        $enResponse->assertSee('We guarantee the authenticity');
    }

    /**
     * Draft page returns 404.
     */
    public function test_draft_page_returns_404(): void
    {
        Page::factory()->create([
            'slug_ar' => 'draft-page-ar',
            'status' => 'draft',
        ]);

        $this->get('/ar/pages/draft-page-ar')->assertStatus(404);
    }

    /**
     * Gallery index renders active items in both locales.
     */
    public function test_gallery_index_renders_active_items(): void
    {
        $gallery = GalleryItem::factory()->create([
            'title_ar' => 'جناح الأقمشة الإيطالية',
            'title_en' => 'Italian Fabrics Pavilion',
            'is_active' => true,
        ]);

        $arResponse = $this->get('/ar/gallery');
        $arResponse->assertStatus(200);
        $arResponse->assertSee($gallery->title_ar);

        $enResponse = $this->get('/en/gallery');
        $enResponse->assertStatus(200);
        $enResponse->assertSee($gallery->title_en);
    }

    /**
     * About brand page renders in both locales.
     */
    public function test_about_page_renders_in_both_locales(): void
    {
        $arResponse = $this->get('/ar/about');
        $arResponse->assertStatus(200);
        $arResponse->assertSee('اليابان | Japan');

        $enResponse = $this->get('/en/about');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('Absolute Authenticity');
    }

    /**
     * Contact page renders in both locales.
     */
    public function test_contact_page_renders(): void
    {
        $response = $this->get('/ar/contact');
        $response->assertStatus(200);
        $response->assertSee('تواصل مع مستشاري سلطان للأقمشة');
    }

    /**
     * Contact form validates required fields.
     */
    public function test_contact_form_validation(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', '')
            ->set('email', 'not-an-email')
            ->set('message', '')
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'message']);
    }

    /**
     * Contact form submits successfully and creates ContactMessage.
     */
    public function test_contact_form_submits_message_successfully(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'فهد الأحمد')
            ->set('email', 'fahad@example.com')
            ->set('phone', '+966509876543')
            ->set('subject', 'استفسار عن حياكة خاصة')
            ->set('message', 'أود الاستفسار عن توفر أقمشة كتان إيطالي بكميات كبيرة.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'فهد الأحمد',
            'email' => 'fahad@example.com',
            'phone' => '+966509876543',
            'subject' => 'استفسار عن حياكة خاصة',
            'status' => 'new',
        ]);
    }

    /**
     * Contact form honeypot blocks automated bots.
     */
    public function test_contact_form_honeypot_discards_bot(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Bot Name')
            ->set('email', 'bot@spam.com')
            ->set('message', 'Spam message text content.')
            ->set('security_check', 'I am a spam bot')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertDatabaseMissing('contact_messages', [
            'email' => 'bot@spam.com',
        ]);
    }

    /**
     * Alternate URLs translate between localized slugs for category, collection, and page.
     */
    public function test_alternate_urls_translate_slugs(): void
    {
        $category = Category::factory()->create([
            'slug_ar' => 'cat-arabic-slug',
            'slug_en' => 'cat-english-slug',
            'is_active' => true,
        ]);

        $col = Collection::factory()->create([
            'slug_ar' => 'col-arabic-slug',
            'slug_en' => 'col-english-slug',
            'status' => 'published',
        ]);

        $page = Page::factory()->create([
            'slug_ar' => 'page-arabic-slug',
            'slug_en' => 'page-english-slug',
            'status' => 'published',
        ]);

        // Category
        $catResponse = $this->get('/ar/categories/cat-arabic-slug');
        $catResponse->assertStatus(200);
        $catResponse->assertSee('href="http://localhost/en/categories/cat-english-slug"', false);

        // Collection
        $colResponse = $this->get('/ar/collections/col-arabic-slug');
        $colResponse->assertStatus(200);
        $colResponse->assertSee('href="http://localhost/en/collections/col-english-slug"', false);

        // Page
        $pageResponse = $this->get('/ar/pages/page-arabic-slug');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('href="http://localhost/en/pages/page-english-slug"', false);
    }
}
