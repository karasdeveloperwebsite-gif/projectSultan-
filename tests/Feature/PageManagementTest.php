<?php

namespace Tests\Feature;

use App\Livewire\Admin\Pages\PageCreate;
use App\Livewire\Admin\Pages\PageEdit;
use App\Livewire\Admin\Pages\PageIndex;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_page_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        // 1. Create page via dedicated page
        Livewire::test(PageCreate::class)
            ->set('form.title_en', 'About The Sultan')
            ->set('form.title_ar', 'عن السلطان')
            ->set('form.slug_en', 'about-the-sultan')
            ->set('form.slug_ar', 'عن-السلطان')
            ->set('form.content_en', 'Premium luxury furniture showroom.')
            ->set('form.content_ar', 'معرض أثاث فاخر متميز.')
            ->set('form.meta_title_en', 'About The Sultan - Luxury Furniture')
            ->set('form.meta_title_ar', 'عن السلطان - أثاث فاخر')
            ->set('form.meta_description_en', 'Discover the story behind The Sultan.')
            ->set('form.meta_description_ar', 'اكتشف قصة معرض السلطان للأثاث.')
            ->set('form.status', 'published')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.pages'));

        $this->assertDatabaseHas('pages', [
            'slug_en' => 'about-the-sultan',
            'slug_ar' => 'عن-السلطان',
            'status' => 'published',
        ]);

        $page = Page::where('slug_en', 'about-the-sultan')->firstOrFail();
        $this->assertNotNull($page->published_at);

        // 2. Update page via dedicated edit page
        Livewire::test(PageEdit::class, ['page' => $page])
            ->set('form.title_en', 'About The Sultan Group')
            ->set('form.status', 'draft')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.pages'));

        $page->refresh();
        $this->assertSame('About The Sultan Group', $page->title_en);
        $this->assertSame('draft', $page->status);
        $this->assertNull($page->published_at);

        // 3. Delete page on index
        Livewire::test(PageIndex::class)
            ->call('deletePage', $page->id);

        $this->assertDatabaseMissing('pages', [
            'id' => $page->id,
        ]);
    }

    public function test_page_publishing_status_and_scope(): void
    {
        $published = Page::factory()->create(['status' => 'published', 'published_at' => now()]);
        $draft = Page::factory()->create(['status' => 'draft', 'published_at' => null]);

        $publishedPages = Page::published()->get();

        $this->assertTrue($publishedPages->contains($published));
        $this->assertFalse($publishedPages->contains($draft));
    }

    public function test_page_bilingual_seo_accessors(): void
    {
        $page = Page::factory()->create([
            'meta_title_en' => 'Official Privacy Policy',
            'meta_title_ar' => 'سياسة الخصوصية الرسمية',
            'meta_description_en' => 'Data protection statement',
            'meta_description_ar' => 'بيان حماية البيانات والخصوصية',
        ]);

        app()->setLocale('ar');
        $this->assertSame('سياسة الخصوصية الرسمية', $page->meta_title);
        $this->assertSame('بيان حماية البيانات والخصوصية', $page->meta_description);

        app()->setLocale('en');
        $this->assertSame('Official Privacy Policy', $page->meta_title);
        $this->assertSame('Data protection statement', $page->meta_description);
    }

    public function test_page_slug_uniqueness_validation(): void
    {
        $this->actingAs($this->admin);

        Page::factory()->create([
            'slug_en' => 'terms-conditions',
            'slug_ar' => 'الشروط-والأحكام',
        ]);

        $page2 = Page::factory()->create([
            'slug_en' => 'return-policy',
            'slug_ar' => 'سياسة-الاسترجاع',
        ]);

        // Attempt to create page with duplicated slugs via dedicated create page
        Livewire::test(PageCreate::class)
            ->set('form.title_en', 'Duplicate Terms')
            ->set('form.title_ar', 'الشروط المكررة')
            ->set('form.slug_en', 'terms-conditions')
            ->set('form.slug_ar', 'الشروط-والأحكام')
            ->call('save')
            ->assertHasErrors(['form.slug_en', 'form.slug_ar']);

        // Updating page2 with its own slug should succeed (ignore self) via dedicated edit page
        Livewire::test(PageEdit::class, ['page' => $page2])
            ->set('form.title_en', 'Updated Return Policy')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.pages'));

        // Updating page2 with page1's slug should fail
        Livewire::test(PageEdit::class, ['page' => $page2])
            ->set('form.slug_en', 'terms-conditions')
            ->call('save')
            ->assertHasErrors(['form.slug_en']);
    }

    public function test_page_scope_by_slug(): void
    {
        $page = Page::factory()->create([
            'slug_en' => 'shipping-delivery',
            'slug_ar' => 'الشحن-والتوصيل',
        ]);

        $this->assertTrue(Page::bySlug('shipping-delivery')->where('id', $page->id)->exists());
        $this->assertTrue(Page::bySlug('الشحن-والتوصيل')->where('id', $page->id)->exists());
        $this->assertFalse(Page::bySlug('non-existent-slug')->exists());
    }
}
