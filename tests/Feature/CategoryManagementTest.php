<?php

namespace Tests\Feature;

use App\Livewire\Admin\Categories\CategoryCreate;
use App\Livewire\Admin\Categories\CategoryEdit;
use App\Livewire\Admin\Categories\CategoryIndex;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    /**
     * Test creating a category via Livewire dedicated page.
     */
    public function test_can_create_category_via_livewire(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CategoryCreate::class)
            ->set('form.name_en', 'Pure Wool')
            ->set('form.name_ar', 'صوف خالص')
            ->set('form.slug_en', 'pure-wool')
            ->set('form.slug_ar', 'pure-wool-ar')
            ->set('form.description_en', 'Finest pure wool collection.')
            ->set('form.description_ar', 'أفخم تشكيلة من الصوف الخالص.')
            ->set('form.is_active', true)
            ->set('form.sort_order', 5)
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/wool.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.categories'));

        $category = Category::where('slug_en', 'pure-wool')->first();
        $this->assertNotNull($category);
        $this->assertEquals('صوف خالص', $category->name_ar);
        $this->assertEquals(5, $category->sort_order);
        $this->assertTrue($category->is_active);
        $this->assertNotNull($category->primaryImage);
        $this->assertEquals('https://example.com/wool.jpg', $category->primaryImage->external_url);
    }

    /**
     * Test updating an existing category via dedicated edit page.
     */
    public function test_can_update_category_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $category = Category::factory()->create([
            'name_en' => 'Cotton Textiles',
            'name_ar' => 'منسوجات قطنية',
            'slug_en' => 'cotton-textiles',
            'slug_ar' => 'cotton-textiles-ar',
        ]);

        Livewire::test(CategoryEdit::class, ['category' => $category])
            ->set('form.name_en', 'Premium Cotton Textiles')
            ->set('form.name_ar', 'منسوجات قطنية فاخرة')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.categories'));

        $fresh = $category->fresh();
        $this->assertEquals('Premium Cotton Textiles', $fresh->name_en);
        $this->assertEquals('منسوجات قطنية فاخرة', $fresh->name_ar);
    }

    /**
     * Test parent-child category relationships.
     */
    public function test_category_parent_child_hierarchy(): void
    {
        $this->actingAs($this->admin);

        $parent = Category::factory()->create([
            'name_en' => 'Silk Fabrics',
            'name_ar' => 'أقمشة الحرير',
        ]);

        $child = Category::factory()->create([
            'parent_id' => $parent->id,
            'name_en' => 'Italian Silk',
            'name_ar' => 'حرير إيطالي',
        ]);

        $this->assertEquals($parent->id, $child->parent->id);
        $this->assertTrue($parent->children->contains($child));
        $this->assertCount(1, $parent->children);
    }

    /**
     * Test preventing circular hierarchy (category cannot have itself or descendant as parent).
     */
    public function test_prevent_circular_hierarchy_assignment(): void
    {
        $this->actingAs($this->admin);

        $parent = Category::factory()->create([
            'name_en' => 'Parent Category',
        ]);

        $child = Category::factory()->create([
            'parent_id' => $parent->id,
            'name_en' => 'Child Category',
        ]);

        $grandchild = Category::factory()->create([
            'parent_id' => $child->id,
            'name_en' => 'Grandchild Category',
        ]);

        // 1. Setting category's parent to itself must fail validation
        Livewire::test(CategoryEdit::class, ['category' => $parent])
            ->set('form.parent_id', $parent->id)
            ->call('save')
            ->assertHasErrors(['form.parent_id']);

        // 2. Setting category's parent to its child must fail validation
        Livewire::test(CategoryEdit::class, ['category' => $parent])
            ->set('form.parent_id', $child->id)
            ->call('save')
            ->assertHasErrors(['form.parent_id']);

        // 3. Setting category's parent to its grandchild must fail validation
        Livewire::test(CategoryEdit::class, ['category' => $parent])
            ->set('form.parent_id', $grandchild->id)
            ->call('save')
            ->assertHasErrors(['form.parent_id']);
    }

    /**
     * Test preventing deletion of category that has products.
     */
    public function test_prevent_deleting_category_containing_products(): void
    {
        $this->actingAs($this->admin);

        $category = Category::factory()->create([
            'name_en' => 'Linen Fabrics',
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name_en' => 'Linen Shirt Fabric',
        ]);

        Livewire::test(CategoryIndex::class)
            ->call('deleteCategory', $category->id);

        $this->assertContains('error', session()->get('_flash.new', []));
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    /**
     * Test preventing deletion of category that has subcategories.
     */
    public function test_prevent_deleting_category_containing_subcategories(): void
    {
        $this->actingAs($this->admin);

        $parent = Category::factory()->create([
            'name_en' => 'Main Category',
        ]);

        Category::factory()->create([
            'parent_id' => $parent->id,
            'name_en' => 'Subcategory',
        ]);

        Livewire::test(CategoryIndex::class)
            ->call('deleteCategory', $parent->id);

        $this->assertContains('error', session()->get('_flash.new', []));
        $this->assertDatabaseHas('categories', ['id' => $parent->id]);
    }

    /**
     * Test deleting an empty category succeeds.
     */
    public function test_can_delete_empty_category(): void
    {
        $this->actingAs($this->admin);

        $category = Category::factory()->create([
            'name_en' => 'Deletable Category',
        ]);

        Livewire::test(CategoryIndex::class)
            ->call('deleteCategory', $category->id);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
