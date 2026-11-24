<?php

namespace Tests\Feature;

use App\Livewire\Admin\Categories\CategoryEdit;
use App\Models\Category;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryEditImageBugTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_category_edit_preserves_existing_image_when_not_changing(): void
    {
        $category = Category::factory()->create();
        $category->media()->create([
            'source' => 'external',
            'external_url' => 'https://example.com/initial.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CategoryEdit::class, ['category' => $category])
            ->set('form.name_en', 'Updated Category Name')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.categories'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name_en' => 'Updated Category Name',
        ]);

        $this->assertEquals('https://example.com/initial.jpg', $category->fresh()->imageUrl);
    }

    public function test_category_edit_replaces_image_with_new_local_upload(): void
    {
        Storage::fake('public');
        $file1 = UploadedFile::fake()->image('old.jpg');
        $file2 = UploadedFile::fake()->image('new.jpg');

        $category = Category::factory()->create();
        $media1 = app(\App\Services\MediaService::class)->attachLocal($category, $file1, isPrimary: true);

        Storage::disk('public')->assertExists($media1->path);

        Livewire::actingAs($this->admin)
            ->test(CategoryEdit::class, ['category' => $category])
            ->set('form.image_source', 'local')
            ->set('form.image_file', $file2)
            ->call('save')
            ->assertHasNoErrors();

        $category->refresh();
        $this->assertNotEquals($media1->path, $category->primaryImage->path);
        Storage::disk('public')->assertExists($category->primaryImage->path);
        Storage::disk('public')->assertMissing($media1->path);
    }

    public function test_category_edit_replaces_image_with_external_url(): void
    {
        $category = Category::factory()->create();
        $category->media()->create([
            'source' => 'external',
            'external_url' => 'https://example.com/first.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CategoryEdit::class, ['category' => $category])
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/second.jpg')
            ->call('save')
            ->assertHasNoErrors();

        $category->refresh();
        $this->assertEquals('https://example.com/second.jpg', $category->primaryImage->external_url);
    }

    public function test_category_edit_can_remove_image(): void
    {
        $category = Category::factory()->create();
        $category->media()->create([
            'source' => 'external',
            'external_url' => 'https://example.com/to-remove.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CategoryEdit::class, ['category' => $category])
            ->set('form.remove_image', true)
            ->call('save')
            ->assertHasNoErrors();

        $category->refresh();
        $this->assertNull($category->primaryImage);
    }

    public function test_existing_category_5_updates_successfully_without_type_or_slug_errors(): void
    {
        $cat5 = Category::find(5);
        if (!$cat5) {
            $cat5 = Category::create([
                'id' => 5,
                'name_ar' => 'تتاؤرؤؤرؤر',
                'name_en' => 'اتاتاتا',
                'slug_ar' => 'cat5-ar',
                'slug_en' => 'cat5-en',
                'description_ar' => 'وصف تجريبي',
                'description_en' => 'Test description',
                'is_active' => true,
                'sort_order' => 0,
            ]);
        }

        Livewire::actingAs($this->admin)
            ->test(CategoryEdit::class, ['category' => $cat5])
            ->set('form.name_ar', 'أقمشة الحرير الإيطالي الممتاز')
            ->set('form.name_en', 'Premium Italian Silk Fabrics')
            ->set('form.parent_id', '') // testing empty string normalization
            ->call('save')
            ->assertHasNoErrors();

        $cat5->refresh();
        $this->assertEquals('أقمشة الحرير الإيطالي الممتاز', $cat5->name_ar);
        $this->assertEquals('Premium Italian Silk Fabrics', $cat5->name_en);
        $this->assertNull($cat5->parent_id);
    }
}
