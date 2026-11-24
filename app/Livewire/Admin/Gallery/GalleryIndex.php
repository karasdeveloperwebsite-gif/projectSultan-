<?php

namespace App\Livewire\Admin\Gallery;

use App\Models\GalleryItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Showroom Gallery')]
class GalleryIndex extends Component
{
    use WithPagination;

    public function toggleActive(GalleryItem $item): void
    {
        $this->authorize('update', $item);
        $item->update(['is_active' => !$item->is_active]);
        session()->flash('success', __('admin.gallery_status_updated'));
    }

    public function deleteItem(GalleryItem $item): void
    {
        $this->authorize('delete', $item);
        $item->delete();
        session()->flash('success', __('admin.gallery_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', GalleryItem::class);

        $items = GalleryItem::with('primaryImage')->orderBy('sort_order')->paginate(12);
        return view('livewire.admin.gallery.gallery-index', [
            'items' => $items,
            'heading' => __('admin.gallery'),
        ]);
    }
}
