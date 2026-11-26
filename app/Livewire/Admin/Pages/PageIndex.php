<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Page;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('CMS Pages Management & Page Builder')]
class PageIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function deletePage(Page $page): void
    {
        $this->authorize('delete', $page);

        if ($page->isSystemPage()) {
            session()->flash('error', __('admin.system_page_cannot_be_deleted'));
            return;
        }

        $page->delete();
        session()->flash('success', __('admin.page_deleted'));
    }

    public function toggleStatus(Page $page): void
    {
        $this->authorize('update', $page);

        $newStatus = $page->status === 'published' ? 'draft' : 'published';
        $page->update([
            'status' => $newStatus,
            'published_at' => $newStatus === 'published' ? ($page->published_at ?: now()) : null,
        ]);

        session()->flash('success', __('admin.page_status_updated'));
    }

    public function toggleNav(Page $page): void
    {
        $this->authorize('update', $page);

        $page->update([
            'show_in_nav' => !$page->show_in_nav,
        ]);

        session()->flash('success', __('admin.nav_visibility_updated'));
    }

    public function render()
    {
        $this->authorize('viewAny', Page::class);

        $query = Page::withCount('sections')
            ->with('slider')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title_ar', 'like', '%' . $this->search . '%')
                    ->orWhere('title_en', 'like', '%' . $this->search . '%')
                    ->orWhere('slug_ar', 'like', '%' . $this->search . '%')
                    ->orWhere('slug_en', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $pages = $query->paginate(12);

        return view('livewire.admin.pages.page-index', [
            'pages' => $pages,
            'heading' => __('admin.pages'),
        ]);
    }
}
