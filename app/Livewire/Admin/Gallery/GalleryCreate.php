<?php

namespace App\Livewire\Admin\Gallery;

use App\Livewire\Forms\GalleryItemForm;
use App\Models\GalleryItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Add Gallery Item')]
class GalleryCreate extends Component
{
    use WithFileUploads;

    public GalleryItemForm $form;

    public function mount(): void
    {
        $this->authorize('create', GalleryItem::class);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', GalleryItem::class);
        $item = $this->form->store();
        session()->flash('success', __('admin.gallery_created'));

        if ($continue) {
            return redirect()->route('admin.gallery.edit', $item);
        }

        return redirect()->route('admin.gallery');
    }

    public function render()
    {
        return view('livewire.admin.gallery.gallery-form', [
            'isEditing' => false,
            'heading' => __('admin.add_gallery_item'),
        ]);
    }
}
