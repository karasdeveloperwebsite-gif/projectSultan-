<?php

namespace App\Livewire\Admin\Products;

use App\Livewire\Forms\ProductInputForm;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductColor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Create Fabric Product')]
class ProductCreate extends Component
{
    use WithFileUploads;

    public ProductInputForm $form;

    public function mount(): void
    {
        $this->authorize('create', Product::class);
    }

    public function addFeature(): void
    {
        $this->form->addFeature();
    }

    public function removeFeature(int $index): void
    {
        $this->form->removeFeature($index);
    }

    public function setPrimaryMedia(int $mediaId): void
    {
        $this->form->setPrimaryMedia($mediaId);
    }

    public function removeExistingMedia(int $mediaId): void
    {
        $this->form->removeExistingMedia($mediaId);
    }

    public function removeNewImage(int $index): void
    {
        $this->form->removeNewImage($index);
    }

    public function addExternalUrl(): void
    {
        $this->form->addExternalUrl();
    }

    public function removeExternalUrl(int $index): void
    {
        $this->form->removeExternalUrl($index);
    }

    public function moveMediaUp(int $index): void
    {
        $this->form->moveMediaUp($index);
    }

    public function moveMediaDown(int $index): void
    {
        $this->form->moveMediaDown($index);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', Product::class);
        $product = $this->form->store();
        session()->flash('success', __('admin.product_created'));

        if ($continue) {
            return redirect()->route('admin.products.edit', $product);
        }

        return redirect()->route('admin.products');
    }

    public function render()
    {
        $categories = Category::orderBy('name_en')->get();
        $collections = Collection::orderBy('name_en')->get();

        return view('livewire.admin.products.product-form', [
            'isEditing' => false,
            'categories' => $categories,
            'collections' => $collections,
            'colors' => ProductColor::active()->ordered()->get(),
            'heading' => __('admin.create_product'),
        ]);
    }
}
