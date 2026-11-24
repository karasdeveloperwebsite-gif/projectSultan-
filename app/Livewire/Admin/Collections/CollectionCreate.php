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
#[Title('Create Fabric Collection')]
class CollectionCreate extends Component
{
    use WithFileUploads;

    public CollectionForm $form;

    public function mount(): void
    {
        $this->authorize('create', Collection::class);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', Collection::class);
        $collection = $this->form->store();
        session()->flash('success', __('admin.collection_created'));

        if ($continue) {
            return redirect()->route('admin.collections.edit', $collection);
        }

        return redirect()->route('admin.collections');
    }

    public function render()
    {
        $products = Product::orderBy('name_en')->get();

        return view('livewire.admin.collections.collection-form', [
            'isEditing' => false,
            'products' => $products,
            'heading' => __('admin.create_collection'),
        ]);
    }
}
