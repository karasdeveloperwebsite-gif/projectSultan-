<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Page;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('CMS Pages Management')]
class PageIndex extends Component
{
    use WithPagination;

    public function deletePage(Page $page): void
    {
        $this->authorize('delete', $page);
        $page->delete();
        session()->flash('success', __('admin.page_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', Page::class);

        $pages = Page::orderBy('id', 'desc')->paginate(10);
        return view('livewire.admin.pages.page-index', [
            'pages' => $pages,
            'heading' => __('admin.pages'),
        ]);
    }
}
