<?php

namespace Tests\Feature;

use App\Livewire\Admin\Collections\CollectionCreate;
use App\Livewire\Admin\Collections\CollectionEdit;
use App\Livewire\Admin\Collections\CollectionIndex;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CollectionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->category = Category::factory()->create();
    }

    /**
     * Test Collection CRUD operations via Livewire.
     */
    public function test_collection_crud_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $p1 = Product::factory()->create(['category_id' => $this->category->id, 'name_en' => 'Silk 1']);
        $p2 = Product::factory()->create(['category_id' => $this->category->id, 'name_en' => 'Silk 2']);

        // 1. Create Collection via dedicated page
        Livewire::test(CollectionCreate::class)
            ->set('form.name_en', 'Royal Autumn Velvet')
            ->set('form.name_ar', 'مخمل الخريف الملكي')
            ->set('form.slug_en', 'royal-autumn-velvet')
            ->set('form.slug_ar', 'royal-autumn-velvet-ar')
            ->set('form.status', 'published')
            ->set('form.is_featured', true)
            ->set('form.sort_order', 1)
            ->set('form.product_ids', [$p1->id, $p2->id])
            ->set('form.image_source', 'external')
            ->set('form.image_url', 'https://example.com/autumn.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.collections'));

        $collection = Collection::where('slug_en', 'royal-autumn-velvet')->first();
        $this->assertNotNull($collection);
        $this->assertEquals('مخمل الخريف الملكي', $collection->name_ar);
        $this->assertTrue($collection->is_featured);
        $this->assertEquals('published', $collection->status);
        $this->assertCount(2, $collection->products);

        // 2. Update Collection (remove p2, keep p1) via dedicated edit page
        Livewire::test(CollectionEdit::class, ['collection' => $collection])
            ->set('form.name_en', 'Exclusive Royal Autumn Velvet')
            ->set('form.product_ids', [$p1->id])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.collections'));

        $fresh = $collection->fresh();
        $this->assertEquals('Exclusive Royal Autumn Velvet', $fresh->name_en);
        $this->assertCount(1, $fresh->products);
        $this->assertTrue($fresh->products->contains($p1));
        $this->assertFalse($fresh->products->contains($p2));

        // 3. Delete Collection on index
        Livewire::test(CollectionIndex::class)
            ->call('deleteCollection', $collection->id);

        $this->assertDatabaseMissing('collections', ['id' => $collection->id]);
        $this->assertDatabaseHas('products', ['id' => $p1->id]); // Verify products not deleted
    }

    /**
     * Test products synchronization and duplicate prevention in Collection.
     */
    public function test_collection_product_synchronization_and_uniqueness(): void
    {
        $this->actingAs($this->admin);

        $collection = Collection::factory()->create([
            'name_en' => 'Italian Wool Showcase',
        ]);

        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'name_en' => 'Italian Tweed',
        ]);

        // Attach product with order
        $collection->products()->sync([
            $product->id => ['sort_order' => 1]
        ]);

        $this->assertCount(1, $collection->products);

        // Re-sync with duplicate ID shouldn't create multiple pivot rows
        $collection->products()->sync([
            $product->id => ['sort_order' => 1]
        ]);

        $this->assertCount(1, $collection->fresh()->products);
    }

    /**
     * Test sorting products inside collection by pivot sort_order.
     */
    public function test_collection_products_sorted_by_pivot_order(): void
    {
        $collection = Collection::factory()->create();

        $p1 = Product::factory()->create(['category_id' => $this->category->id, 'name_en' => 'Item 1']);
        $p2 = Product::factory()->create(['category_id' => $this->category->id, 'name_en' => 'Item 2']);
        $p3 = Product::factory()->create(['category_id' => $this->category->id, 'name_en' => 'Item 3']);

        $collection->products()->attach([
            $p1->id => ['sort_order' => 30],
            $p2->id => ['sort_order' => 10],
            $p3->id => ['sort_order' => 20],
        ]);

        $sortedNames = $collection->products->pluck('name_en')->toArray();
        $this->assertEquals(['Item 2', 'Item 3', 'Item 1'], $sortedNames);
    }
}
