<?php

namespace App\Livewire\Admin\Products;

use App\Livewire\Forms\ProductInputForm;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit Fabric Product')]
class ProductEdit extends Component
{
    use WithFileUploads;

    public ProductInputForm $form;
    public Product $product;

    public function mount(Product $product): void
    {
        $this->authorize('update', $product);
        $this->product = $product->load(['primaryImage', 'collections']);
        $this->form->setProduct($this->product);
    }

    public function addFeature(): void
    {
        $this->form->addFeature();
    }

    public function removeFeature(int $index): void
    {
        $this->form->removeFeature($index);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->product);
        $this->form->update();
        session()->flash('success', __('admin.product_updated'));

        if ($continue) {
            $this->product->refresh()->load(['primaryImage', 'collections']);
            $this->form->setProduct($this->product);
            return null;
        }

        return redirect()->route('admin.products');
    }

    public function render()
    {
        $categories = Category::orderBy('name_en')->get();
        $collections = Collection::orderBy('name_en')->get();

        return view('livewire.admin.products.product-form', [
            'isEditing' => true,
            'categories' => $categories,
            'collections' => $collections,
            'product' => $this->product,
            'heading' => __('admin.edit_product'),
        ]);
    }
}
