<?php

namespace Tests\Feature;

use App\Livewire\Admin\Gallery\GalleryCreate;
use App\Livewire\Admin\Gallery\GalleryEdit;
use App\Livewire\Admin\Gallery\GalleryIndex;
use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_gallery_item_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        // 1. Create gallery item via dedicated page
        Livewire::test(GalleryCreate::class)
            ->set('form.title_en', 'Luxury Living Room')
            ->set('form.title_ar', 'غرفة معيشة فاخرة')
            ->set('form.description_en', 'Modern fabric sofa set')
            ->set('form.description_ar', 'طقم كنب قماش مودرن')
            ->set('form.sort_order', 1)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $this->assertDatabaseHas('gallery_items', [
            'title_en' => 'Luxury Living Room',
            'title_ar' => 'غرفة معيشة فاخرة',
            'description_en' => 'Modern fabric sofa set',
            'description_ar' => 'طقم كنب قماش مودرن',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $item = GalleryItem::where('title_en', 'Luxury Living Room')->firstOrFail();

        // 2. Update gallery item via dedicated edit page
        Livewire::test(GalleryEdit::class, ['galleryItem' => $item])
            ->set('form.title_en', 'Royal Living Room')
            ->set('form.sort_order', 4)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $this->assertDatabaseHas('gallery_items', [
            'id' => $item->id,
            'title_en' => 'Royal Living Room',
            'sort_order' => 4,
        ]);

        // 3. Delete gallery item on index
        Livewire::test(GalleryIndex::class)
            ->call('deleteItem', $item->id);

        $this->assertDatabaseMissing('gallery_items', [
            'id' => $item->id,
        ]);
    }

    public function test_gallery_bilingual_captions_and_accessors(): void
    {
        $item = GalleryItem::factory()->create([
            'title_en' => 'Italian Velvet Armchair',
            'title_ar' => 'كرسي مخمل إيطالي',
            'description_en' => 'Handcrafted velvet elegance.',
            'description_ar' => 'أناقة المخمل المشغول يدوياً.',
        ]);

        app()->setLocale('ar');
        $this->assertSame('كرسي مخمل إيطالي', $item->title);
        $this->assertSame('أناقة المخمل المشغول يدوياً.', $item->description);

        app()->setLocale('en');
        $this->assertSame('Italian Velvet Armchair', $item->title);
        $this->assertSame('Handcrafted velvet elegance.', $item->description);
    }

    public function test_gallery_sorting_and_toggle(): void
    {
        $this->actingAs($this->admin);

        $item1 = GalleryItem::factory()->create(['sort_order' => 10, 'is_active' => true]);
        $item2 = GalleryItem::factory()->create(['sort_order' => 2, 'is_active' => true]);
        $item3 = GalleryItem::factory()->create(['sort_order' => 5, 'is_active' => false]);

        // Test toggleActive on index
        Livewire::test(GalleryIndex::class)
            ->call('toggleActive', $item1->id);
        $this->assertFalse($item1->fresh()->is_active);

        // Test scopeOrdered
        $orderedIds = GalleryItem::ordered()->pluck('id')->toArray();
        $this->assertSame([$item2->id, $item3->id, $item1->id], $orderedIds);
    }

    public function test_gallery_media_handling(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // 1. Upload local image via dedicated create page
        $file = UploadedFile::fake()->image('gallery_living.jpg', 1200, 800);

        Livewire::test(GalleryCreate::class)
            ->set('form.title_en', 'Modern Showroom Corner')
            ->set('form.image_source', 'local')
            ->set('form.image_file', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $itemWithLocal = GalleryItem::where('title_en', 'Modern Showroom Corner')->firstOrFail();
        $this->assertNotNull($itemWithLocal->primaryImage);
        $this->assertSame('local', $itemWithLocal->primaryImage->source);
        Storage::disk('public')->assertExists($itemWithLocal->primaryImage->file_path);

        // 2. Attach external URL via dedicated create page
        Livewire::test(GalleryCreate::class)
            ->set('form.title_en', 'Architectural Design Corner')
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://images.unsplash.com/photo-gallery-sample.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.gallery'));

        $itemWithExt = GalleryItem::where('title_en', 'Architectural Design Corner')->firstOrFail();
        $this->assertNotNull($itemWithExt->primaryImage);
        $this->assertSame('external', $itemWithExt->primaryImage->source);
        $this->assertSame('https://images.unsplash.com/photo-gallery-sample.jpg', $itemWithExt->primaryImage->external_url);
    }
}
