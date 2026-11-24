<?php

namespace App\Livewire\Admin\Gallery;

use App\Livewire\Forms\GalleryItemForm;
use App\Models\GalleryItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit Gallery Item')]
class GalleryEdit extends Component
{
    use WithFileUploads;

    public GalleryItemForm $form;
    public GalleryItem $item;

    public function mount(GalleryItem $galleryItem): void
    {
        $this->authorize('update', $galleryItem);
        $this->item = $galleryItem->load('primaryImage');
        $this->form->setItem($this->item);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->item);
        $this->form->update();
        session()->flash('success', __('admin.gallery_updated'));

        if ($continue) {
            $this->item->refresh()->load('primaryImage');
            $this->form->setItem($this->item);
            return null;
        }

        return redirect()->route('admin.gallery');
    }

    public function render()
    {
        return view('livewire.admin.gallery.gallery-form', [
            'isEditing' => true,
            'item' => $this->item,
            'heading' => __('admin.edit_gallery_item'),
        ]);
    }
}
