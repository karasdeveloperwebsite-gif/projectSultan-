<?php

namespace App\Livewire\Admin\Collections;

use App\Livewire\Forms\CollectionForm;
use App\Models\Collection;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit Fabric Collection')]
class CollectionEdit extends Component
{
    use WithFileUploads;

    public CollectionForm $form;
    public Collection $collection;

    public function mount(Collection $collection): void
    {
        $this->authorize('update', $collection);
        $this->collection = $collection->load(['primaryImage', 'products']);
        $this->form->setCollection($this->collection);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->collection);
        $this->form->update();
        session()->flash('success', __('admin.collection_updated'));

        if ($continue) {
            $this->collection->refresh()->load(['primaryImage', 'products']);
            $this->form->setCollection($this->collection);
            return null;
        }

        return redirect()->route('admin.collections');
    }

    public function render()
    {
        $products = Product::orderBy('name_en')->get();

        return view('livewire.admin.collections.collection-form', [
            'isEditing' => true,
            'products' => $products,
            'collection' => $this->collection,
            'heading' => __('admin.edit_collection'),
        ]);
    }
}
