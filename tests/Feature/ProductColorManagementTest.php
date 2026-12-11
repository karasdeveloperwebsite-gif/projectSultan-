<?php

namespace Tests\Feature;

use App\Livewire\Admin\Products\ProductColorIndex;
use App\Livewire\Admin\Products\ProductEdit;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductColorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_colors_and_assign_multiple_verified_colors_to_products(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->get(route('admin.product-colors'))->assertOk();

        Livewire::test(ProductColorIndex::class)
            ->set('name_ar', 'كحلي')
            ->set('name_en', 'Navy')
            ->set('hex', '#14243A')
            ->call('save')
            ->assertHasNoErrors();
        $navy = ProductColor::where('name_en', 'Navy')->firstOrFail();

        $black = ProductColor::create(['name_ar' => 'أسود', 'name_en' => 'Black', 'hex' => '#171717', 'is_active' => true]);
        $product = Product::factory()->create(['category_id' => Category::factory()->create()->id]);

        Livewire::test(ProductEdit::class, ['product' => $product])
            ->set('form.color_ids', [(string) $navy->id, (string) $black->id])
            ->call('save', true)
            ->assertHasNoErrors();

        $this->assertEqualsCanonicalizing([$navy->id, $black->id], $product->fresh()->colors->modelKeys());
    }

    public function test_assigned_colors_cannot_be_deleted_and_can_be_deactivated(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $color = ProductColor::create(['name_ar' => 'أبيض', 'name_en' => 'White', 'hex' => '#FFFFFF', 'is_active' => true]);
        $product = Product::factory()->create();
        $product->colors()->attach($color);

        Livewire::test(ProductColorIndex::class)
            ->call('delete', $color)
            ->assertHasErrors('color')
            ->call('toggleActive', $color)
            ->assertHasNoErrors();

        $this->assertDatabaseHas('product_colors', ['id' => $color->id, 'is_active' => false]);
        $this->assertDatabaseHas('product_color_product', ['product_color_id' => $color->id, 'product_id' => $product->id]);
    }
}
